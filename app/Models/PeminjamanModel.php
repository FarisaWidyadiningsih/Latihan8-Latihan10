<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_user',
        'id_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    public function getAll()
    {
        return $this->select('peminjaman.*, user.nama, buku.judul_buku')
            ->join('user', 'user.id = peminjaman.id_user')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->orderBy('peminjaman.id', 'DESC')
            ->findAll();
    }
}
