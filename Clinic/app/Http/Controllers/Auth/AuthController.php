<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    function ShowLoginForm(){
        return view('auth.login');
    }


public function showRegisterForm()
{
    return view('auth.register');
}

function register(RegisterRequest $request){
        $data=$request->validated();
        if(isset($data['image'])){
           $data['image']=uploadImage($data['image'],'users');                 
        }
           $data['image']=$imageName ?? 'default.jpg';
         $user=User::create($data);
               if($user){
            return to_route('auth.login')->with('success','Account created successfully!');
        }
        
        return back()->with('error','Failed to create account!');
    }
    function login(LoginRequest $request){
      $data=$request->validated();
      if(Auth::guard('admin')->attempt($data)){
    return to_route('admin.dashboard')->with("success","welcome admin!");
      }
       if(Auth::guard('web')->attempt($data)){
         return to_route('home')->with("success","welcome user!");
       }
       return back()->withErrors(['email'=>"The Provided credinatial do not match our records"]);
      }
      function logout(){
      Auth::guard('admin')->logout();
    Auth::guard('web')->logout();
      return to_route('home')->with('success','loggged out successfully');
    }
}