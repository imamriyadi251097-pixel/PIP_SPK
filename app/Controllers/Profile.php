<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session   = session();
    }

    private function checkLogin()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Silahkan login terlebih dahulu.')->send();
        }
    }

    public function index()
    {
        $this->checkLogin();

        $user = $this->userModel->find($this->session->get('user_id'));

        return view('profile/index', compact('user'));
    }

    public function update()
    {
        $this->checkLogin();

        $userId = $this->session->get('user_id');

        $this->userModel->update($userId, [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email')
        ]);

        // Update session agar dashboard ikut berubah
        $this->session->set([
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email')
        ]);

        // 🔥 LANGSUNG KE DASHBOARD
        return redirect()->to('/dashboard')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function uploadPhoto()
    {
        $this->checkLogin();

        $file = $this->request->getFile('photo');

        if (!$file || !$file->isValid()) {
            return redirect()->to('/profile')->with('error', 'File tidak valid.');
        }

        $uploadPath = FCPATH . 'uploads/profile/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);

        $photoPath = 'uploads/profile/' . $newName;

        $this->userModel->update($this->session->get('user_id'), [
            'photo' => $photoPath
        ]);

        $this->session->set('user_photo', '/' . $photoPath);

        return redirect()->to('/profile')->with('success', 'Foto profil berhasil diunggah.');
    }
}
