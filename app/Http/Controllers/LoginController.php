<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('admin.index');
    }

    
    public function login(Request $request)
    {
        // dd($request->all());
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('admin.dashboard')->with('success','login successfully'); 
        }

        return back()->withErrors([
            'email' => 'Invalid login credentials',
        ]);
    }


    public function logout(Request $request)
    {
        dd('ll');
        Auth::logout();                         
        $request->session()->invalidate();       
        $request->session()->regenerateToken(); 

        return redirect('/login');              
    }
}
