<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesananResource;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        return PesananResource::collection(Pesanan::latest()->get());
    }

    public function store(Request $request, Konser $konser): JsonResponse
    {
        $data = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $pesanan = DB::transaction(function () use ($konser, $data) {

            $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);
                if ($data['jumlah'] > $terkunci->sisa) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
                ]);
            }

            $pesanan = Pesanan::create([
                'konser_id' => $terkunci->id,
                'nama_pemesan' => $data['nama_pemesan'],
                'email' => $data['email'],
                'jumlah' => $data['jumlah'],
                'harga_satuan' => $terkunci->harga,
                'total' => $terkunci->harga * $data['jumlah'],
                'status' => Pesanan::MENUNGGU_BAYAR,
            ]);
            
            $terkunci->decrement('sisa', $data['jumlah']);
            
            return $pesanan;
        });

        return (new PesananResource($pesanan))
            ->response()
            ->setStatusCode(201);
    }
    
    public function bayar(Pesanan $pesanan): JsonResponse|PesananResource
    {
        $hasil = DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return null;
            }

            $terkunci->update(['status' => Pesanan::LUNAS]);

            return $terkunci;
        });

        if (! $hasil) {
            return response()->json([
                'message' => 'Hanya pesanan berstatus menunggu_bayar yang bisa dibayar.',
            ], 409);
        }

        return new PesananResource($hasil);
    }

    public function batal(Pesanan $pesanan): JsonResponse|PesananResource
    {
        $hasil = DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return null;
            }

            Konser::lockForUpdate()->findOrFail($terkunci->konser_id)
                ->increment('sisa', $terkunci->jumlah);

            $terkunci->update(['status' => Pesanan::BATAL]);

            return $terkunci;
        });

        if (! $hasil) {
            return response()->json([
                'message' => 'Hanya pesanan berstatus menunggu_bayar yang bisa dibatalkan.',
            ], 409);
        }

        return new PesananResource($hasil);
    }
}