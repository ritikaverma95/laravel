<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class imageController extends Controller
{
     public function showForm()
    {
        return view('formimage');
    }
 public function store(Request $request)
{
 $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'nullable|string',
        
        ]);

        // Save to DB
        FormModel::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return redirect()->route('form.show')->with('success', 'Form submitted successfully!');
    }
}

