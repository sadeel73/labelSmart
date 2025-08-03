<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Users;

class PasswordRestController extends BaseController
{
    public function index()
    {
        return view('pages/forgot_password');
    }

    public function reset()
    {
        $username = $this->request->getPost('username');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        $userModel = new Users();
        $user = $userModel->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Username not found.');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match.');
        }

        if (strlen($newPassword) < 5) {
            return redirect()->back()->with('error', 'Password must be at least 5 characters.');
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $userModel->update($user['id'], ['password' => $hashed]);

        return redirect()->back()->with('success', 'Password has been reset successfully.');
    }
}