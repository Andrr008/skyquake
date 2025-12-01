<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Enums\RoleEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function loginAdmin(Request $request){
        try{

            $credential = $request->validate([
                'email'=>'required|email|max:255',
                'password'=>'required|string|min:8',
            ]);
            $remember = $request->has('remember');
            if (Auth::attempt($credential, $remember)){
                session()->regenerate();
                return redirect()->route('admin.dashboard')->with('message', 'Logged in successfully!');
            }
            return redirect()->back()->with('message', 'Login failed!, check your credentials');
        }catch(\Exception $e){
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function loginUser(Request $request){
        try{

            $credential = $request->validate([
                'email'=>'required|email|max:255',
                'password'=>'required|string|min:8',
            ]);
            $remember = $request->has('remember');
            if (Auth::attempt($credential, $remember)){
                session()->regenerate();
                return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
            }
            return redirect()->back()->with('message', 'Login failed!, check your credentials');
        }catch(\Exception $e){
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function registrasi(Request $request)
    {
        try{
            $validated = $request->validate([
                'name'=> 'required|string|max:255',
                'email'=> 'required|string|email|max:255|unique:users',
                'password'=>'required|string|min:8',
            ]);
            $validated['role'] = RoleEnum::USER->value;
            $validated['password'] = bcrypt($validated['password']);
            User::create($validated);
            return redirect()->route('login')->with('message', 'Success');
        }catch(\Exception $e){
            return redirect()->back()->with('message', $e->getMessage());
        }
    }



    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('message', 'Logout Success');
    }

}
