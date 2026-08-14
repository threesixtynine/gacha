<?php

namespace App\Http\Controllers\Tools;

use App\User;
use App\Http\Requests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::all();
        return view('admin.index', compact('users'));
    }

    public function edit_user(User $profile)
    {
        return view('admin.index', compact('users'));
    }

    public function show(User $profile)
    {
        return view('admin.index', compact('users'));
    }
}
