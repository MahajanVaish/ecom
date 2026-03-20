<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register()
    {
        return view('Auth.register');
    }


    public function registerUser(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'lname' => 'required',
            'email' => 'required|email:rfc,dns|max:255|unique:users',
            'password' => 'required|min:6',
            'c_password' => 'required|same:password'
        ]);


        User::create([
            'name' => $request->name,
            'lname' => $request->lname,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);


        return redirect()->route('login')->with('status', 'Registration Successful');
    }



    public function login()
    {
        return view('Auth.login');
    }


    public function loginUser(Request $request)
    {
        $creditials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        // dd($creditials);
        if (Auth::attempt($creditials)) {
            return redirect()->route('dashboard')->with('status', 'Login Successful');
        }
        return redirect()->route('login')->with('error', 'Invalid creditials');
    }


    public function logout(){
        Auth::logout();
        return redirect()->route('login')->with('status', 'Logout Successful');
    }
}
