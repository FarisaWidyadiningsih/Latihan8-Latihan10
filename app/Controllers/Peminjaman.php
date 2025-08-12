<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $bukuModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel       = new BukuModel();
    }

    // Tampilkan data peminjaman
    public function index()
    {
        $data = [
            'judul'      => 'Data Peminjaman',
            'peminjaman' => $this->peminjamanModel->getAll()
        ];

        return view('templates/header', $data)
            . view('templates/sidebar', $data)
            . view('templates/topbar', $data)
            . view('peminjaman/index', $data)
            . view('templates/footer');
    }

    // Tampilkan daftar buku untuk dipinjam
    public function form()
    {
        $data = [
            'judul' => 'Pinjam Buku',
            'buku'  => $this->bukuModel->getBuku()
        ];

        return view('templates/header', $data)
            . view('templates/sidebar', $data)
            . view('templates/topbar', $data)
            . view('peminjaman/form', $data)
            . view('templates/footer');
    }

    // Proses pinjam buku
    public function tambah($id_buku)
    {
        $userId = session()->get('id');

        $this->peminjamanModel->save([
            'id_user'         => $userId,
            'id_buku'         => $id_buku,
            'tanggal_pinjam'  => date('Y-m-d'),
            'tanggal_kembali' => date('Y-m-d', strtotime('+7 days')),
            'status'          => 'dipinjam'
        ]);

        // Update jumlah buku dipinjam
        $buku = $this->bukuModel->find($id_buku);
        $this->bukuModel->updateDipinjam($id_buku, $buku['dipinjam'] + 1);

        return redirect()->to('/peminjaman');
    }
}
