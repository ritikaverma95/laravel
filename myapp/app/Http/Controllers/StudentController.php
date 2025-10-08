<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Show registration form
    public function create()
    {
        return view('welcome'); // loads welcome.blade.php
    }

    // Store student in DB
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:50',
            'email' => 'required|email|unique:students,email',
        ]);

        Student::create($request->all());

        return redirect()->route('students.create')->with('success', 'Student registered successfully!');
    }
}