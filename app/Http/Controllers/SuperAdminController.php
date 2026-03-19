<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organisation;

class SuperAdminController extends Controller
{
    public function index()
    {
        $organisations = Organisation::withCount('users')->get();
        $admins = User::where('role', 'admin')->get();

        return view('superadmin.superdashboard', compact('organisations', 'admins'));
    }
}
