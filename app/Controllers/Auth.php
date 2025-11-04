<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            $this->session->set([
                'logged_in' => true,
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'user_role' => $user['role'],
                'is_donor' => $user['is_donor']
            ]);
            
            return redirect()->to('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password!');
        }
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }
        
        $data['blood_types'] = $this->getBloodTypes();
        return view('auth/register', $data);
    }

    public function attemptRegister()
    {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'blood_type' => 'required',
            'phone' => 'required',
            'city' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $userData = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'blood_type' => $this->request->getPost('blood_type'),
            'phone' => $this->request->getPost('phone'),
            'city' => $this->request->getPost('city'),
            'is_donor' => 1
        ];
        
        if ($this->userModel->save($userData)) {
            return redirect()->to('/login')->with('success', 'Registration successful! You can now login.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Registration failed. Please try again.');
        }
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/');
    }
}