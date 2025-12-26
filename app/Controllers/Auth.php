<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url());
        }


        if ($this->request->getMethod() == 'POST') {
            $userModel = new UserModel();
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $user = $userModel->where('username', $username)->first();

            if ($user && password_verify($password, $user['password'])) {
                session()->set([
                    'logged_in' => true,
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'user_id' => $user['id']
                ]);
                return redirect()->to(base_url());
            }

            return redirect()->back()->with('error', 'Username atau password salah.');
        }
    }

    public function loginRender()
    {
        return view('booking/login', ['title' => 'Login Admin']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url());
    }
}
