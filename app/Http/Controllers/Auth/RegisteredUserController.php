<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign default role 'pasien' if roles are managed via Spatie
        if (method_exists($user, 'assignRole')) {
            try {
                $user->assignRole('pasien');
            } catch (\Exception $e) {
                // ignore if role doesn't exist yet
            }
        }

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on role
        if ($user->hasRole('admin')) {
            return redirect('/admin');
        }

        if ($user->hasRole('terapis') || $user->hasRole('therapist')) {
            return redirect('/therapist-center');
        }

    // default pasien -> redirect to public site (beranda)
    return redirect(route('beranda', absolute: false));
    }
}
