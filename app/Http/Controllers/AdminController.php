<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function verifications()
    {
        return view('admin.verifications');
    }

    public function jobs()
    {
        return view('admin.jobs');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
