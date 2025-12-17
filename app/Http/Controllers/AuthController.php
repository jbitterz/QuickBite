<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\Rider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Show registration form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        // Base validation
        $rules = [
            'role' => 'required|in:customer,restaurant,rider',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    
        // Role-specific rules
        if ($request->role === 'customer') {
            $rules['name'] = 'required|string|max:255';
        }
    
        if ($request->role === 'restaurant') {
            $rules['name'] = 'required|string|max:255'; // restaurant name
            $rules['address'] = 'required|string|max:255';
            if ($request->hasFile('image')) {
                $filename = time() . '_' . $request->image->getClientOriginalName();
                $request->image->storeAs('public/restaurant_images', $filename);
                $imagePath = $filename;
            }
        }
    
        if ($request->role === 'rider') {
            $rules['name'] = 'required|string|max:255';
            $rules['vehicle_type'] = 'required|string|max:255';
            $rules['license_plate'] = 'required|string|max:50';
        }
    
        $validated = $request->validate($rules);
    
        // Create main user
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'name' => $validated['name'], // always required
        ]);
    
        // Restaurant profile
        if ($user->role === 'restaurant') {
            Restaurant::create([
                'name' => $request->name,
                'address' => $request->address,
                'owner_id' => $user->id,
                'image' => $imagePath ?? null
            ]);
        }
    
        // Rider profile
        if ($user->role === 'rider') {
            Rider::create([
                'user_id' => $user->id,
                'vehicle_type' => $validated['vehicle_type'],
                'license_plate' => $validated['license_plate'],
            ]);
        }
    
        Auth::login($user);
    
        return redirect()->route('dashboard');
    }
    


    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ✅ Redirect all roles to the single dashboard route
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
