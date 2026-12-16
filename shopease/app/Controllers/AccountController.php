<?php

namespace App\Controllers;

use App\Models\UserModel;

class AccountController extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find(session()->get('user_id'));

        return view('frontend/akun', ['title' => 'Akun Saya', 'user' => $user]);
    }
}
