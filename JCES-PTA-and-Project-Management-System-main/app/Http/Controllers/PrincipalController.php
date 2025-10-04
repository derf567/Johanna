<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrincipalController extends Controller
{
    /**
     * Display the principal dashboard.
     */
    public function index()
    {
        // Check if user is principal
        if (Auth::user()->role !== 'principal') {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        return view('principal');
    }
}