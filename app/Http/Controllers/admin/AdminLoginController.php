<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function index(){
        
        return view('admin.login');
    }
    
    public function authenticate(Request $request){
        
        
        $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        ]);
        
        if(Auth::guard('admin')->attempt($credentials,$request->get('remember'))){
            $admin  = 
            Auth::guard('admin')->user();
            if($admin->role ==2){
              return redirect()->route('admin.dashboard');
            }
            else{
              Auth::guard('admin')->logout();
              return redirect()->route('admin.login')->with('error', 'You are not Authorizes to access admi panel');    
              //return redirect()->route('admin.dashboard');   
            }
        }
        else{
          return redirect()->route('admin.login')->with('error', 'Email/ password is incorrect');
        }
    }
    public function logout(Request $request){
         Auth::guard('admin')->logout();
         return redirect()->route('admin.login');
    }
}
