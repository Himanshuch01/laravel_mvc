<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function showEmployee()
    {
        $name = "Rahul";
        $department = "IT";

        return view('employee', compact('name','department'));
    }
}