<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class User extends BaseController
{
    protected $userModel;
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper('form');
    }
    
    public function index()
    {
        $data = [
            'judul' => 'Profil Saya',
            'user' => $this->userModel->where('email', session()->get('email'))->first()
        ];
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('user/index', $data)
        . view('templates/footer');
    }
    
    public function edit() {
        $data = [
            'judul' => 'Edit Profil',
            'user' => $this->userModel->where('email', session()->get('email'))->first()
        ];
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('user/edit', $data)
        . view('templates/footer');
    }

    public function update() {
        $email = session()->get('email');
        $nama = $this->request->getVar('nama');
        $this->userModel->set('nama', $nama)->where('email', $email)->update();
        session()->setFlashdata('pesan', '<div class="alert alert-success">Profil berhasil diubah</div>');
        return redirect()->to('/user');
    }
    
    public function anggota()
    {
        $data = [
            'judul' => 'Data Anggota',
            'anggota' => $this->userModel->getAllAnggota()
        ];
        return view('templates/header', $data)
        . view('templates/sidebar', $data)
        . view('templates/topbar', $data)
        . view('user/anggota', $data)
        . view('templates/footer');
    }
    
    public function hapus($id)
    {
        $this->userModel->delete($id);
        session()->setFlashdata('pesan', '<div class="alert alert-success">Anggota berhasil dihapus.</div>');
        return redirect()->to('/user/anggota');
    }
}