<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Email;

class EmailController extends Controller
{
    // app/Http/Controllers/EmailController.php
    public function registrarCorreo(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:suscriptores',
        ]);
        Email::create([
            'email' => $request->email,
        ]);
        return redirect()->back()->with('success', 'Gracias por tu registro');
    }
}


