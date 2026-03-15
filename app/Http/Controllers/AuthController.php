<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
            'firstname' => 'required',
            'lastname'  => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => [
                'required',
                'min:8',
                'regex:/[a-zA-Z]/', 
                'regex:/[0-9]/',     
                'confirmed'          
            ],
        ], [
            'email.required' => 'Email address is required',
            'email.email'    => 'Please provide a valid e-mail address',
            'password.regex' => 'Password must be at least 8 characters and contain letters and numbers',
            'password.confirmed' => 'This field value must be the same as "Password".',
        ]);

            $user = \App\Models\User::create([
                'firstname'  => $request->firstname,
                'lastname'   => $request->lastname,
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
                'subscribed' => $request->has('subscribed') ? 1 : 0,
]);

        //return redirect('/')->with('success', 'Registration successful!');
        \Illuminate\Support\Facades\Auth::login($user);
        return redirect('/success');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/success');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }   
}
