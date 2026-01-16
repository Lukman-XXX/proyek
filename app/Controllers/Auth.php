<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }
    
    // Tampilkan halaman login
    public function login()
    {
        // Jika sudah login, redirect berdasarkan role
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            if ($role === 'admin') {
                return redirect()->to('/admin/dashboard');
            }
            // Pelanggan kembali ke home
            return redirect()->to('/');
        }
        
        $data = [
            'title' => 'Login - Perabot Kayu',
            'errors' => session()->getFlashdata('errors') ?? []
        ];
        
        return view('auth/login', $data);
    }
    
    // Proses login
    public function attemptLogin()
    {
        $rules = [
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username harus diisi'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password minimal 3 karakter'
                ]
            ]
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        // Cari user berdasarkan username atau email
        $user = $this->userModel
                     ->where('username', $username)
                     ->orWhere('email', $username)
                     ->first();
        
        if (!$user) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Username tidak ditemukan!');
        }
        
        // Verify password
        $passwordVerified = password_verify($password, $user['password']);
        
        if (!$passwordVerified) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Password salah!');
        }
        
        // Set session
        $sessionData = [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
            'logged_in' => true
        ];
        
        session()->set($sessionData);
        
        // Redirect berdasarkan role - Admin ke Dashboard, Pelanggan ke Home
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')
                           ->with('success', 'Login berhasil! Selamat datang, Admin ' . $user['username']);
        } else {
            return redirect()->to('/')
                           ->with('success', 'Login berhasil! Selamat datang, ' . $user['username']);
        }
    }

    //lupa password
    public function forgotPassword()
    {
        return view('auth/forgot_password', [
            'title' => 'Lupa Password'
        ]);
    }
    public function sendResetLink()
    {
        $email = $this->request->getPost('email');
        $user  = $this->userModel->where('email', $email)->first();

        if ($user) {
            $token = bin2hex(random_bytes(32));

            $this->userModel->update($user['id'], [
                'reset_token' => $token,
                'reset_expires_at' => date('Y-m-d H:i:s', time() + 3600)
            ]);

            $resetLink = base_url('reset-password?token=' . $token);

            // MODE DEVELOPMENT → log saja
            log_message('info', 'RESET PASSWORD LINK: ' . $resetLink);
        }

        return redirect()->back()
            ->with('success', 'Jika email terdaftar, link reset telah dikirim.');
    }
    public function resetPassword()
    {
        $token = $this->request->getGet('token');

        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/login')
                ->with('error', 'Link reset tidak valid atau kadaluarsa.');
        }

        return view('auth/reset_password', [
            'title' => 'Reset Password',
            'token' => $token
        ]);
    }

    


    // Tampilkan halaman register
    public function register()
    {
        // Jika sudah login, redirect ke home
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        
        $data = [
            'title' => 'Daftar - Perabot Kayu',
            'errors' => session()->getFlashdata('errors') ?? []
        ];
        
        return view('auth/register', $data);
    }

    // Proses registrasi
    public function attemptRegister()
    {
        $rules = [
            'username' => [
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username harus diisi',
                    'min_length' => 'Username minimal 3 karakter',
                    'max_length' => 'Username maksimal 50 karakter',
                    'is_unique' => 'Username sudah digunakan'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|max_length[100]|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email harus diisi',
                    'valid_email' => 'Format email tidak valid',
                    'max_length' => 'Email maksimal 100 karakter',
                    'is_unique' => 'Email sudah terdaftar'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]|max_length[255]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password minimal 6 karakter',
                    'max_length' => 'Password maksimal 255 karakter'
                ]
            ],
            'password_confirm' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password harus diisi',
                    'matches' => 'Konfirmasi password tidak cocok'
                ]
            ]
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                        ->withInput()
                        ->with('errors', $this->validator->getErrors());
        }
        
        // Hash password
        $hashedPassword = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        
        // Save user
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $hashedPassword,
            'role' => 'user' // Default role adalah user/pelanggan
        ]);
        
        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
    
    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}