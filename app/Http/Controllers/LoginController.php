<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\WelcomeUser;

class LoginController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('guest.auth');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            session(['last_login' => now()]);

            return $this->redirectByRole()
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'Pelanggan',
        ]);

        $user->notify(new WelcomeUser());

        return redirect()
            ->route('guest.auth')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('guest.auth');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver = Socialite::driver('google');

            $googleUser = $driver->user();
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('guest.auth')
                ->with('error', 'Login Google gagal. Silakan coba lagi.');
        }

        // Cari user berdasarkan email, kalau belum ada dibuatkan
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?? $googleUser->getEmail(),
                'password' => Hash::make(Str::random(32)),
                'role' => 'Pelanggan',
            ]
        );

        if ($user->wasRecentlyCreated) {
            $user->notify(new WelcomeUser());
        }

        Auth::login($user);

        $request->session()->regenerate();

        session(['last_login' => now()]);

        return $this->redirectByRole()
            ->with('success', 'Login berhasil!');
    }

    private function redirectByRole(): RedirectResponse
    {
        if (Auth::user()->role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('guest.home');
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat Datang')
            ->line('Akun Anda berhasil dibuat. ')
            ->salutation('Salam, Sistem Management');
    }
}
