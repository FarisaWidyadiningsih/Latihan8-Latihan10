<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class Pengembalian extends BaseController
{
    protected $peminjamanModel;
    protected $bukuModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel       = new BukuModel();
    }

    // Tampilkan data pengembalian
    public function index()
    {
        $data = [
            'judul'      => 'Pengembalian Buku',
            'peminjaman' => $this->peminjamanModel->getAll()
        ];

        return view('templates/header', $data)
            . view('templates/sidebar', $data)
            . view('templates/topbar', $data)
            . view('pengembalian/index', $data)
            . view('templates/footer');
    }

    // Proses pengembalian buku
    public function kembalikan($id)
    {
        $pinjam = $this->peminjamanModel->find($id);

        // Update status peminjaman menjadi dikembalikan
        $this->peminjamanModel->update($id, ['status' => 'dikembalikan']);

        // Update jumlah dipinjam buku menjadi 0
        $this->bukuModel->updateDipinjam($pinjam['id_buku'], 0);

        return redirect()->to('/pengembalian');
    }
}
