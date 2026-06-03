<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function allUser()
    {
        return view('about');
    }
     public function addUser()
    {
        return view('services');
    }
}
