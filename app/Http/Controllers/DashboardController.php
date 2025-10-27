<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cek role user
        if ($user->role === 'admin') {
            return view('dashboard.admin', compact('user'));
        } else {
            return view('dashboard.customer', compact('user'));
        }
    }
}
