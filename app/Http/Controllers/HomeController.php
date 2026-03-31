<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Redirect user based on their role after login.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->email === 'admin@techmedico.com') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'medecin') {
            return redirect()->route('medecin.dashboard');
        } else {
            return redirect()->route('patient.dashboard');
        }
    }
}