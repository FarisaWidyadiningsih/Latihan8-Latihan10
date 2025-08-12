<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kategori'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'kategori' => 'required|max_length[128]|is_unique[kategori.kategori,id,{id}]'
    ];

    protected $validationMessages = [
        'kategori' => [
            'required'   => 'Kategori harus diisi',
            'is_unique'  => 'Kategori sudah ada'
        ]
    ];

    // ✅ Fungsi untuk ambil semua data kategori
    public function getAllKategori()
    {
        return $this->findAll();
    }

    // ✅ Fungsi untuk ambil data kategori dalam format array [id => nama_kategori]
    public function getKategoriOptions()
    {
        $data = $this->findAll();
        $options = [];
        foreach ($data as $row) {
            $options[$row['id']] = $row['kategori'];
        }
        return $options;
    }
}
