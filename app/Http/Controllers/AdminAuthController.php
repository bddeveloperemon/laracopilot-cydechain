<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    private $adminCredentials = [
        [
            'email' => 'admin@portfolio.com',
            'password' => 'admin123',
            'name' => 'Portfolio Admin',
            'role' => 'Administrator'
        ],
        [
            'email' => 'developer@portfolio.com',
            'password' => 'dev123',
            'name' => 'Developer',
            'role' => 'Content Manager'
        ]
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login', ['credentials' => $this->adminCredentials]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $admin
                ]);
                
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $admin['name'] . '!');
            }
        }

        return back()->with('error', 'Invalid credentials. Please try again.');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login')->with('success', 'Successfully logged out!');
    }
}