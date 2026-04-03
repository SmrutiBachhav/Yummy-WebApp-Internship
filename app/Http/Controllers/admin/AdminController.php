<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login(Request $request) {
        $credantials = $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        //Authentication
        //attempt($credantials) find the match of the data stored in credantials(email, password) in db
        if(Auth::attempt($credantials)) {
            
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('sucess','Logged in as Admin successfully');
        } else {
            return redirect()->route('login')->with('error',"Enter valid email and password ");
        }
    }

    public function dashboardPage() {
        return view('admin.dashboard');
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('home');
    }
}
