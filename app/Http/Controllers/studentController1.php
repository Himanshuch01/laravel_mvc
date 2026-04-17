<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class studentController1 extends Controller 
{
    public function create()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3',
            'name' => 'required',
            'password' => 'required|min:6',
            'email' => 'required|email'
        ]);

        

        return "Data submitted successfully!";
    }
}