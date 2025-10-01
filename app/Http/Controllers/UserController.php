<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->user_type === 'user') {
            // dashboard người dùng thường
            return view('dashboard'); // resources/views/dashboard.blade.php
        } elseif (Auth::check() && Auth::user()->user_type === 'admin') {
            // dashboard admin
            return view('admin.dashboard'); // resources/views/admin/dashboard.blade.php
        }

        // Chưa đăng nhập / loại không hợp lệ -> về login
        return redirect()->route('login');
    }
}