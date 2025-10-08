<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Basic route example
    public function home()
    {
        return view('home');
    }

    // Display list of students
    public function index()
    {
        $students = Student::all(); // Capital "S" in Student, since it's a class name
        return view('students', compact('students')); // Use 'students' not 'student'
    }
    //route with parameters
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('student', compact('student'));
    }

    // Named route redirection
    public function redirectToHome()
    {
        return redirect()->route('homepage');
    }
}
