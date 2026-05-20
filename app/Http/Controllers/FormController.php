<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    // Handle form submission
    public function submit(Request $request)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        // Get data
        $name = $request->input('name');
        $email = $request->input('email');

        // Example response
        return response()->json([
            'message' => 'Form submitted successfully!',
            'name' => $name,
            'email' => $email
        ]);
    }
}