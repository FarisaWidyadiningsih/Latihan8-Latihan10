<?php


namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Session\Session;
use CodeIgniter\Validation\ValidationInterface;
use Config\Services;


class Autentifikasi extends BaseController
{
    protected UserModel $userModel;
    protected ValidationInterface $validation;
    protected Session $session;


    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->validation = Services::validation();
        $this->session = Services::session();
    }


    public function index(): string|RedirectResponse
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
                
        }

        return $this->_login();
    }


    private function _login(): RedirectResponse
    {
        $email = htmlspecialchars($this->request->getVar('email'));
        $password = $this->request->getVar('password');
        $user = $this->userModel->where('email', $email)->first();
        // Jika usernya ada
        if ($user) {
            // Jika user sudah aktif
            if ($user['is_active'] === 1) {
                // Cek password
                if (md5($password) === $user['password']) {
                    $sessionData = [
                        'email' => $user['email'],
                        'role_id' => $user['role_id']
                    ];
                    $this->session->set($sessionData);
                    if ($user['role_id'] === 1) {
                        return redirect()->to('/admin');
                    }
                    if ($user['image'] === 'default.jpg') {
                        $this->session->setFlashdata('pesan',
                            '<div class="alert alert-info alert-message" role="alert">Silahkan Ubah Profile Anda untuk Ubah Photo Profil</div>');
                    }
                    return redirect()->to('/user');
                }
                $this->session->setFlashdata('pesan',
                    '<div class="alert alert-danger alert-message" role="alert">Password salah!!</div>');
                return redirect()->to('/autentifikasi');
            }
            $this->session->setFlashdata('pesan',
                '<div class="alert alert-danger alert-message" role="alert">User belum diaktifasi!!</div>');
            return redirect()->to('/autentifikasi');
        }
        $this->session->setFlashdata('pesan',
            '<div class="alert alert-danger alert-message" role="alert">Email tidak terdaftar!!</div>');
        return redirect()->to('/autentifikasi');
    }


    public function logout(): RedirectResponse
    {
        $this->session->destroy();
        $this->session->setFlashdata('pesan',
            '<div class="alert alert-success alert-message" role="alert">Anda telah logout!</div>');
        return redirect()->to('/autentifikasi');
    }

    public function registrasi()
    {
        $data = [
            'judul' => 'Registrasi Member',
            'validation' => \Config\Services::validation()
        ];

        return view('templates/aute_header', $data)
            . view('autentifikasi/registrasi')
            . view('templates/aute_footer');
    }

    public function simpanRegistrasi()
    {
        if (!$this->validate([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[user.email]',
            'password1' => 'required|min_length[8]',
            'password2' => 'matches[password1]'
        ])) {
            return redirect()->to('/autentifikasi/registrasi')
                ->withInput()->with('validation', $this->validator);
        }

        $this->userModel->save([
            'nama' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),
            'image' => 'default.jpg',
            'password' => md5($this->request->getVar('password1')),
            'role_id' => 1, // default member
            'is_active' => 1,
            'date_created' => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('pesan', '<div class="alert alert-success">Akun berhasil dibuat. Silakan login.</div>');
        return redirect()->to('/autentifikasi');
    }
}