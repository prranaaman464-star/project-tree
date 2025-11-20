<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function registerForm(){
        return view('auth.register');
    }

    public function register(Request $request){

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Mail::to($user->email)->send( new WelcomeMail($user));

        return view('auth.login');
    }

    public function loginForm(){
        return view('auth.login');
    }

    public function login(Request $request){

        $request->validate([
            'email' => 'required',
            'password' => 'required|min:5',
        ]);
        
        $req_data_check = $request->only('email','password');

        if(!Auth::attempt($req_data_check)){
            return back()->with('error','Please try again');
        }

        return view('dashboard');
    }

    public function logout(){

        Auth::logout();
        return view('auth.login');
    }
}
