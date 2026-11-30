<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        return view('login'); // Nanti kita buat file view-nya
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Jika sebelumnya mencari resi tertentu dari halaman depan (landing page)
            if ($trackNum = session()->pull('pending_track_number')) {
                $shipment = \App\Models\Shipment::where('shipment_number', $trackNum)->first();
                if ($shipment) {
                    return match ($user->role) {
                        'admin' => redirect()->route('admin.shipments.show', $shipment->id),
                        'logistics_operator' => redirect()->route('operator.shipments.show', $shipment->id),
                        'customer' => redirect()->route('customer.shipments.track', $shipment->id),
                        default => redirect()->route('tracking.map', ['shipment_id' => $shipment->id]),
                    };
                }
            }

            // Pengalihan halaman standar berdasarkan role user
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role === 'logistics_operator') {
                return redirect()->intended('/operator/dashboard');
            } else {
                return redirect()->intended('/customer/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    // 3. Tampilkan Halaman Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. Proses Register (Khusus Customer baru)
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer', // Pendaftaran umum otomatis sebagai customer
        ]);

        Auth::login($user);

        return redirect('/customer/dashboard');
    }

    // 5. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}