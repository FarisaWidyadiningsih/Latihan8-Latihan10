<?php namespace App\Controllers;
use App\Models\KategoriModel;
class Kategori extends BaseController
{
    protected $kategoriModel;
    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }
    
    public function index()
    {
        $data = [
            'judul' => 'Data Kategori Buku',
            'kategori' => $this->kategoriModel->getAllKategori()
        ];
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('kategori/index', $data)
        . view('templates/footer');
    }
    
    public function tambah()
    {
        $kategori = $this->request->getVar('kategori');
        $this->kategoriModel->save(['kategori' => $kategori]);
        session()->setFlashdata('pesan', '<div class="alert alert-success">Kategori berhasil ditambahkan.</div>');
        return redirect()->to('/kategori');
    }
    
    public function hapus($id)
    {
        $this->kategoriModel->delete($id);
        session()->setFlashdata('pesan', '<div class="alert alert-success">Kategori berhasil dihapus.</div>');
        return redirect()->to('/kategori');
    }
}