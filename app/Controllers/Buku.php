<?php namespace App\Controllers;
use App\Models\BukuModel;
class Buku extends BaseController
{
    protected $bukuModel;
    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }
    
    public function index()
    {
        $data = [
            'judul' => 'Data Buku',
            'buku' => $this->bukuModel->getBuku()
        ];
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('buku/index', $data)
        . view('templates/footer');
    }
    
    public function tambah()
    {
        $data['judul'] = 'Tambah Buku';
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('buku/tambah', $data)
        . view('templates/footer');
    }
    
    public function simpan()
    {
        $this->bukuModel->save([
            'judul_buku' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun'),
            'isbn' => $this->request->getPost('isbn'),
            'stok' => $this->request->getPost('stok'),
            'dipinjam' => 0, 'dibooking' => 0,
            'image' => 'default.jpg'
        ]);
        
        return redirect()->to('/buku');
    }
    
    public function edit($id)
    {
        $data = [
            'judul' => 'Edit Buku',
            'buku' => $this->bukuModel->getBuku($id)
        ];
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('buku/edit', $data)
        . view('templates/footer');
    }
    
    public function update($id) {
        $this->bukuModel->update($id, [ 'judul_buku' => $this->request->getPost('judul'),
        'pengarang' => $this->request->getPost('pengarang'),
        'penerbit' => $this->request->getPost('penerbit'),
        'tahun_terbit' => $this->request->getPost('tahun'),
        'isbn' => $this->request->getPost('isbn'),
        'stok' => $this->request->getPost('stok')
    ]);
    return redirect()->to('/buku');
}

public function hapus($id) {
    $this->bukuModel->delete($id);
    return redirect()->to('/buku');}
}