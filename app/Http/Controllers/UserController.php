<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'userType' => 'required|in:buyer,seller',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'userType' => $request->userType,
            'status' => true,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/auth')->with(
            'success',
            'Account created successfully. Please login.'
        );
    }

    public function seller($username)
    {
        Gate::authorize('isSeller');
        $product_count = Product::where('user_name', auth()->user()->id)->count();
        return view('seller', [
            'name' => $username
        ], compact('product_count'));

    }

    public function buyer($username)
    {
        Gate::authorize('isBuyer');
        return view('buyer', [
            'name' => $username
        ]);
    }
    public function admin($username)
    {
        Gate::authorize('isAdmin');
        return view('admin', [
            'name' => $username
        ]);
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            if (auth()->user()->isSeller()) {
                return redirect()->route('seller', [
                    'name' => auth()->user()->name
                ]);
            }
            if (auth()->user()->isBuyer()) {
                return redirect()->route('buyer', [
                    'name' => auth()->user()->name
                ]);
            }
            if (auth()->user()->isAdmin()) {
                return redirect()->route('admin', [
                    'name' => auth()->user()->name
                ]);
            }


        }

        return back()->withErrors([
            'email' => 'The email or password is incorrect.',
        ])->onlyInput('email');
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/auth');
    }




}
