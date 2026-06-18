<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PegawaiService;

class PegawaiController extends Controller
{
    protected $pegawaiService;

    public function __construct(PegawaiService $pegawaiService)
    {
        $this->pegawaiService = $pegawaiService;
    }

    public function index()
    {
        return response()->json(
            $this->pegawaiService->getAllPegawai()
        );
    }

    public function show($id)
    {
        $pegawai = $this->pegawaiService->getPegawaiById($id);

        return $pegawai
            ? response()->json($pegawai)
            : response()->json(['message'=>'Pegawai tidak ditemukan'],404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|digits_between:8,18',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:pegawais,email',
        ]);

        $pegawai = $this->pegawaiService->createPegawai($data);

        return response()->json($pegawai,201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nip' => 'required|digits_between:8,18',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:pegawais,email,' . $id,
        ]);

        $pegawai = $this->pegawaiService->updatePegawai($id,$data);

        return $pegawai
            ? response()->json($pegawai)
            : response()->json(['message'=>'Pegawai tidak ditemukan'],404);
    }

    public function destroy($id)
    {
        return $this->pegawaiService->deletePegawai($id)
            ? response()->json(['message'=>'Pegawai berhasil dihapus'])
            : response()->json(['message'=>'Pegawai tidak ditemukan'],404);
    }
}