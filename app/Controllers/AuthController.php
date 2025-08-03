<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Users;
use App\Libraries\hash;
use App\Libraries\Auth;



class AuthController extends BaseController
{ 
    protected $helpers = ['url', 'form'];

    public function login()
    {
        $data = ['pageTitle' => 'Login',
                        'validation'=>null];
        return view('pages/login', $data);
    }

     public function loginHandler()
    {
        $isValid =$this->validate([
            'Username'=>[
                'rules'=>'required|is_not_unique[users.username]' ,
                'errors'=>[
                    'required'=> 'Username is required',
                    'is_not_unique'=>'Username is not exists in our system.'
                ]
                ],
                'Password'=>[
                'rules'=>'required|min_length[5]|max_length[45]' ,
                'errors'=>[
                    'required'=> 'Password is required',
                    'min_length'=>'Password must have at least 5 char in length',
                    'max'=>'Password must not have char more than 45 in length'

                ]
                ]

                
                ]);
                
                 if (!$isValid) {
        return view('pages/login', [
            'pageTitle' => 'Login',
            'validation' => $this->validator
        ]);
    } else {
        $user = new Users();
        $userInfo = $user->where('username', $this->request->getVar('Username'))->first();
        
        if (!$userInfo || !hash::check($this->request->getVar('Password'), $userInfo['password'])) {
            return redirect()->route('login')->with('fail', 'Wrong Password')->withInput();
        } else {
            Auth::setAuth($userInfo);
            return redirect()->route('admin.home');
        }
    }
    }
}
