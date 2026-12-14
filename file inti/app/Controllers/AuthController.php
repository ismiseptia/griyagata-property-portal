<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        $session = session();

        // FIX: Menyelaraskan pengecekan session menggunakan 'logged_in' atau 'isLoggedIn'
        if ($session->get('logged_in') || $session->get('isLoggedIn')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        // Jika GET request, tampilkan form login
        if ($this->request->is('get')) {
            $path = service('uri')->getPath();
            if (strpos($path, 'admin/login') !== false) {
                return view('admin_login');
            } elseif (strpos($path, 'owner/login') !== false) {
                return view('owner_login');
            }
            return redirect()->to('/');
        }

        // 2. Proses Login
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');

        // Cari user berdasarkan email atau username
        $user = $this->userModel
            ->groupStart()
                ->where('email', $email)
                ->orWhere('username', $email)
            ->groupEnd()
            ->first();

        // Verifikasi password (Bisa berupa hash bcrypt atau teks biasa/plain text fallback)
        $passwordValid = false;
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $passwordValid = true;
            } elseif ($password === $user['password']) {
                $passwordValid = true;
            }
        }

        if (!$user || !$passwordValid) {
            session()->setFlashdata('error', 'Username, email, atau password salah.');
            return redirect()->back()->withInput();
        }

        if ($role && strtolower($role) !== strtolower($user['role'])) {
            session()->setFlashdata('error', 'Tipe akun tidak sesuai dengan data login.');
            return redirect()->back()->withInput();
        }

        // Set Session agar Filter tidak menendang kamu keluar
        session()->set([
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'logged_in'  => true,
            'isLoggedIn' => true,
            'is_premium' => isset($user['is_premium']) ? $user['is_premium'] : 0
        ]);

        // LOGIKA REDIRECT TAMBAHAN: Jika ada paket premium yang tertunda (checkout flow)
        if (session()->has('redirect_checkout')) {
            $checkoutParams = session()->get('redirect_checkout');
            session()->remove('redirect_checkout'); // Bersihkan penanda
            
            $url = base_url('payment') . '?' . http_build_query($checkoutParams);
            session()->setFlashdata('success', 'Login Berhasil, Mengalihkan ke Pembayaran...');
            return redirect()->to($url);
        }

        // Arahkan sesuai role menuju dashboard masing-masing
        if (strtolower($user['role']) === 'admin') {
            session()->setFlashdata('success', 'Selamat datang Admin!');
            return redirect()->to(base_url('admin/dashboard'));
        } elseif (strtolower($user['role']) === 'owner') {
            session()->setFlashdata('success', 'Selamat datang Owner!');
            return redirect()->to(base_url('owner/dashboard'));
        } elseif (strtolower($user['role']) === 'agen') {
            session()->setFlashdata('success', 'Selamat datang Agen!');
            return redirect()->to(base_url('agen/dashboard'));
        } elseif (strtolower($user['role']) === 'pembeli') {
            session()->setFlashdata('success', 'Selamat datang Pembeli!');
            return redirect()->to(base_url('pembeli/dashboard'));
        }

        return redirect()->to(base_url('/'));
    }

    /**
     * Proses login dengan Bcrypt password verification (Back-up / API Admin khusus)
     */
    public function processLogin()
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email
        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan')->withInput();
        }

        // Verifikasi password dengan Bcrypt
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah')->withInput();
        }

        // Check if user is active
        if (!$user['is_active']) {
            return redirect()->back()->with('error', 'Akun Anda tidak aktif')->withInput();
        }

        // Check if user is admin
        if ($user['role'] !== 'admin') {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses admin')->withInput();
        }

        // Set session
        $session = session();
        $sessionData = [
            'user_id'    => $user['id'],
            'username'   => $user['username'] ?? $user['name'], // fallback jika struktur kolom berbeda
            'email'      => $user['email'],
            'user_email' => $user['email'],
            'user_name'  => $user['name'] ?? $user['username'],
            'user_role'  => $user['role'],
            'logged_in'  => true,
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ];
        $session->set($sessionData);

        return redirect()->to(base_url('admin/dashboard'))->with('success', 'Selamat datang Admin!');
    }

    /**
     * Logout user
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }

    /**
     * Tampilkan form pendaftaran dan proses data pendaftaran baru
     */
    public function register()
    {
        $session = session();

        // Jika sudah login, kembalikan ke dashboard
        if ($session->get('logged_in') || $session->get('isLoggedIn')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        // Jika GET request, tampilkan view register
        if ($this->request->is('get')) {
            return view('register');
        }

        // Proses POST request pendaftaran
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|min_length[4]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ];

        $errors = [
            'username' => [
                'required'   => 'Username wajib diisi.',
                'min_length' => 'Username minimal terdiri dari 4 karakter.',
                'is_unique'  => 'Username sudah digunakan, silakan pilih yang lain.'
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar, silakan gunakan email lain.'
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal terdiri dari 6 karakter.'
            ]
        ];

        if (!$this->validate($rules, $errors)) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }

        // Ambil data input
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Siapkan data user baru
        $userData = [
            'username'     => $username,
            'email'        => $email,
            'password'     => $password, // Plain text as requested for testing
            'nama_lengkap' => $username, // Fallback nama lengkap
            'role'         => 'pembeli',  // Default role
            'is_premium'   => 0,          // Default premium status
            'created_at'   => date('Y-m-d H:i:s'),
        ];

        // Simpan data ke database
        if ($this->userModel->save($userData)) {
            session()->setFlashdata('success', 'Akun Berhasil Dibuat! Silakan Login.');
            // Redirect ke home page dengan query ?login=1 agar login modal langsung terbuka otomatis
            return redirect()->to(base_url('/?login=1'));
        } else {
            session()->setFlashdata('error', 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.');
            return redirect()->back()->withInput();
        }
    }
}