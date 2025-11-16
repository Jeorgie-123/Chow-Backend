<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{

    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            if ($user->role === 'admin') {

                Auth::login($user);

                Session::put('is_admin_logged_in', true);

                return redirect()->route('admin.dashboard');
            }

            return back()->withErrors(['Only admins can login here']);
        }

        return back()->withErrors(['Invalid Credentials']);
    }

    public function logout()
    {
        Session::forget('is_admin_logged_in');
        Auth::logout();
        return redirect()->route('admin.login');
    }
}
