<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        $request->session()->regenerate();

        if (!Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account is inactive. Please contact JCRC.']);
        }

        return $this->redirectByRole(Auth::user()->role);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'role' => 'patient',
                'is_active' => true,
                'password' => Hash::make($validated['password']),
            ]);

            $nextNumber = PatientProfile::count() + 1;
            PatientProfile::create([
                'user_id' => $user->id,
                'patient_number' => 'JCRC-' . date('Y') . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT),
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $this->patientLanding()->with('status', 'Welcome to JCRC! Your patient account is ready.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'You have been logged out.');
    }

   protected function redirectByRole(string $role)
    {
        return match ($role) {
            'admin', 'receptionist' => redirect()->route('staff.dashboard'),
            'doctor' => redirect()->route('doctor.dashboard'),
            default => $this->patientLanding(),
        };
    }

    /** Send a patient to their dashboard, opened at the service they chose before signing in. */
    private function patientLanding(): RedirectResponse
    {
        $serviceId = session()->pull('booking_service_id');

        return $serviceId
            ? redirect()->to(route('patient.dashboard', ['service_id' => $serviceId]) . '#book-session')
            : redirect()->route('patient.dashboard');
    }
}