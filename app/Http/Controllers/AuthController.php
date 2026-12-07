<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Menyimpan waktu login terakhir ke dalam session
            session(['last_login' => now()]);

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}


public function handleGoogleCallback()
{
    $googleUser = Socialite::driver('google')
        ->SetHttpClient(new Client(['verify'=>false]))
        ->stateless()
        ->user();
    $email_user = $googleUser->email;
    //dd($email_user);

    $user = User::where('email',$email_user)->first();

    if($user){
        Auth::login($user);
        session(['last_login' => now()]);
        return redirect()->intended(route('dashboard.index'));
    }
    return redirect()->route('auth.login')
            ->withErrors('Email'.$email_user.'tidak dikenali');
    /** Kode untuk autentikasi dan redirect */
}
}
