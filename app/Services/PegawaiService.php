<?php

namespace App\Services;

use App\Models\Pegawai;

class PegawaiService
{
    public function getAllPegawai()
    {
        return Pegawai::all();
    }

    public function getPegawaiById($id)
    {
        return Pegawai::find($id);
    }

    public function createPegawai($data)
    {
        return Pegawai::create($data);
    }

    public function updatePegawai($id, $data)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return null;
        }

        $pegawai->update($data);
        return $pegawai;
    }

    public function deletePegawai($id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return false;
        }

        return $pegawai->delete();
    }
}