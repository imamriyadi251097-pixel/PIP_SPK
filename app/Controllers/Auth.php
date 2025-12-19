<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session   = session();
    }

    // =============================
    // HALAMAN LOGIN
    // =============================
    public function index()
    {
        return view('auth/login');
    }

    // =============================
    // PROSES LOGIN
    // =============================
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel
            ->where('username', $username)
            ->first();

        if ($user && password_verify($password, $user['password'])) {

            $this->session->set([
                'logged_in'  => true,
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'name'       => $user['name'],
                'email'      => $user['email'],
                'role'       => $user['role'],
                'user_photo' => $user['photo'] ?? '/images/default-profile.png'
            ]);

            // 🔑 FIX UTAMA → KE DASHBOARD
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau password salah');
    }

    // =============================
    // LOGOUT
    // =============================
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/');
    }

    // =============================
    // HALAMAN REGISTER
    // =============================
    public function register()
    {
        return view('auth/register'); // 🔑 FIX
    }

    // =============================
    // SIMPAN USER BARU
    // =============================
    public function save()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[5]',
            'role'     => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role'     => $this->request->getPost('role'),
            'photo'    => '/images/default-profile.png'
        ]);

        return redirect()->to('/')
            ->with('success', 'Registrasi berhasil. Silahkan login.');
    }
}
