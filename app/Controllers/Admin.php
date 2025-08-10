<?php
namespace App\Controllers;
use App\Models\UserModel;
use App\Models\BukuModel;
use BukuModel as GlobalBukuModel;
use CodeIgniter\Controller;


class Admin extends BaseController
{
    protected $userModel;
    protected $bukuModel;
    protected $session;


    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->bukuModel = new BukuModel();
        $this->session = \Config\Services::session();
    
        // Cek login
        if (!$this->session->get('email')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Halaman tidak ditemukan');
        }
    }


    public function index()
    {
        $data = [
            'judul' => 'Dashboard',
            'user' => $this->userModel->where('email', $this->session->get('email'))->first(),
            'anggota' => $this->userModel->getUserLimit(),
            'buku' => $this->bukuModel->getBuku()
        ];


        return view('templates/header', $data)
            . view('templates/sidebar', $data)
            . view('templates/topbar', $data)
            . view('admin/index', $data)
            . view('templates/footer');
    }
}
