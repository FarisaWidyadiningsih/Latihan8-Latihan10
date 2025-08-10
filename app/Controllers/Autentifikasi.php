<?php


namespace App\Controllers;
use App\Models\UserModel;
use CodeIgniter\Controller;


class Autentifikasi extends BaseController
{
    protected $userModel;
    protected $validation;
    protected $session;


    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->validation = \Config\Services::validation();
        $this->session = \Config\Services::session();
    }


    public function index()
    {
        // Jika statusnya sudah login, maka tidak bisa mengakses halaman login
        if ($this->session->get('email')) {
            return redirect()->to('/user');
        }


        // Validation rules
        $rules = [
            'email' => [
                'rules' => 'required|trim|valid_email',
                'errors' => [
                    'required' => 'Email Harus diisi!!',
                    'valid_email' => 'Email Tidak Benar!!'
                ]
            ],
            'password' => [
                'rules' => 'required|trim',
                'errors' => [
                    'required' => 'Password Harus diisi'
                ]
            ]
        ];


        if (!$this->validate($rules)) {
            $data = [
                'judul' => 'Login',
                'user' => '',
                'validation' => $this->validator
            ];
        
            return view('templates/aute_header', $data)
                . view('autentifikasi/login', $data)
                . view('templates/aute_footer');
        } else {
            return $this->_login();
        }
    }


    private function _login()
    {
        $email = htmlspecialchars($this->request->getVar('email'));
        $password = $this->request->getVar('password');
        $user = $this->userModel->where('email', $email)->first();


        // Jika usernya ada
        if ($user) {
            // Jika user sudah aktif
            if ($user['is_active'] == 1) {
                // Cek password
                if (md5($password) === $user['password']) {
                    $sessionData = [
                        'email' => $user['email'],
                        'role_id' => $user['role_id']
                    ];
                    $this->session->set($sessionData);
                    if ($user['role_id'] == 1) {
                        return redirect()->to('/admin');
                    } else {
                        if ($user['image'] == 'default.jpg') {
                            $this->session->setFlashdata('pesan',
                                '<div class="alert alert-info alert-message" role="alert">Silahkan Ubah Profile Anda untuk Ubah Photo Profil</div>');
                        }
                        return redirect()->to('/user');
                    }
                } else {
                    $this->session->setFlashdata('pesan',
                        '<div class="alert alert-danger alert-message" role="alert">Password salah!!</div>');
                    return redirect()->to('/autentifikasi');
                }
            } else {
                $this->session->setFlashdata('pesan',
                    '<div class="alert alert-danger alert-message" role="alert">User belum diaktifasi!!</div>');
                return redirect()->to('/autentifikasi');
            }
        } else {
            $this->session->setFlashdata('pesan',
                '<div class="alert alert-danger alert-message" role="alert">Email tidak terdaftar!!</div>');
            return redirect()->to('/autentifikasi');
        }
    }


    public function logout()
    {
        $this->session->destroy();
        $this->session->setFlashdata('pesan',
            '<div class="alert alert-success alert-message" role="alert">Anda telah logout!</div>');
        return redirect()->to('/autentifikasi');
    }
}
