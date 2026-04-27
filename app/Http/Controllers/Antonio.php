<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class antonio extends Controller
{
        public function index()
        {
            $users = \App\Models\User::all();
            return view('student.index', compact('users'));
    
        }   
}