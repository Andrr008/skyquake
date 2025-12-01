<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\RoleEnum;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function userIndex(Request $request){
        try{
            $filter = $request->query('filter', 'user');
            $data = User::where('role', $filter)->get();
            return view('admin.dashboard', compact('data'));
        }catch(\Exception $e){
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try{
            $validated = $request->validate([
                'name'=> 'required|string|max:255',
                'email'=> 'required|string|email|max:255|unique:users',
                'password'=>'required|string|min:8',
                'role' => 'required|in:' . implode(',',array_map(fn($case) => $case->value, RoleEnum::cases()))
            ]);
            $validated['password'] = bcrypt($validated['password']);
            User::create($validated);
            return redirect()->back()->with('message', 'User created successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('message', $e->getMessage());
        }
    }
    


    public function update(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . auth()->id(),
            'password' => 'nullable|string|min:8',
        ]);

        $user = auth()->user();

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->back()->with('message', 'Update Successfully');
    } catch (\Exception $e) {
        return redirect()->back()->with('message', $e->getMessage());
    }
}


    public function destroy(Request $request)
    {
        try {
            // $user = Auth::user();
            $user = User::find(Auth::id());
            if ($user) {
                Auth::logout();
                $user->delete();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->with('message', 'Account deleted successfully!');
            }
            return redirect()->back()->withErrors('error', 'No user is logged in.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('error', $e->getMessage());
        }
    }


}
