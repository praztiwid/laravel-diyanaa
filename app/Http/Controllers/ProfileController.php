<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $nama = "Diyana Praztiwi Maharani Putri";
        $email = "deeyanapmp@gmail.com";
        $bio = "Saya adalah mahasiswi TI semester 5";
        return view('profile', compact('nama','email','bio'));
    }
}
