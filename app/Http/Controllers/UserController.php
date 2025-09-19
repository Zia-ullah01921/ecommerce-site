<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
public function login(){
    return view('login');
        
    }
    public function register(){
        return view('register');
        
    }

     public function userRegister(Request $request){
        $validated=$request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|confirmed',
        ]);

        $user=new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=$request->password;
        $user->save();
        return redirect()->route('login');
        
    }

    public function userLogin(Request $request){
        $credentials=$request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }else{
            return redirect()->back()->with('error','worg email ');
        }
    }

    public function dashboard(){
        if (Auth::check()) {
            return view('dashboard');
        }else{
            return redirect()->route('login');
        }
        
    }

    public function userLogout(Request $request)
    {
        Auth::logout(); // user ko logout kar dega
        $request->session()->invalidate(); // session expire
        $request->session()->regenerateToken(); // CSRF token refresh

        return redirect('/')->with('success', 'You have been logged out!');
    }

}
