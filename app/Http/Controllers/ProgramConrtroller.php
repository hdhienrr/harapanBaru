<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgramConrtroller extends Controller
{
        public function program()
    {
        return view('posts.program');
    }
}
