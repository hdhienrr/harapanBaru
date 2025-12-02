<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('posts.login');
    }

    public function processLogin(Request $request)
    {
        return redirect()->route('index');
    }
}
