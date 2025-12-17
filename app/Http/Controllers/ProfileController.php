<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Show the edit profile page
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // Handle form submission
    public function update(Request $request)
    {
        $user = auth()->user();

        $user->username = $request->username;
        $user->email = $request->email;

        if ($user->role === 'restaurant') {
            $user->restaurant_name = $request->restaurant_name;
            $user->cuisine = $request->cuisine;
            $user->address = $request->address;
            $user->is_open = $request->has('is_open');
        } elseif ($user->role === 'customer') {
            $user->phone = $request->phone;
            $user->address = $request->address;
        } elseif ($user->role === 'rider') {
            $user->phone = $request->phone;
            $user->vehicle_type = $request->vehicle_type;
            $user->is_available = $request->has('is_available');
        }

        $user->save();

        return redirect()->back()->with('success', '🎉 Your profile has been updated successfully!');
    }



        public function show()
    {
        $user = Auth::user(); // currently logged-in user
        return view('profile.show', compact('user'));
    }
}
