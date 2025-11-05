<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Login Section
     */

    // Form Login (View)
    public function formLogin() {
        $currentYear = Carbon::now()->year;
        return view('auth.login', compact('currentYear'));
    }

    // Login (Logic)
    public function login(Request $request) {
        // Validasi input
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi!!',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi!'
        ]);

        try {
            // Autentikasi
            if (Auth::attempt($validatedData)) {
                $request->session()->regenerate();
                return redirect()->route('home');
            } else {
                return back()->withErrors([
                    'error' => 'Email atau Password Anda salah'
                ])->onlyInput('email');
            }
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'Terjadi masalah dengan koneksi database. Silahkan coba lagi nanti.'
            ])->onlyInput('email');
        } catch (Exception $e) {
            return back()->withErrors([
                'error' => 'Terjadi kesalahan pada server. Silahkan coba beberapa saat lagi.'
            ])->onlyInput('email');
        }
    }

    /**
     * Home Section
     */

    public function indexHome()
    {
        return view('home');
    }

    /**
     * Master Table Section
     */

    public function indexMaster()
    {
        return view('master-table');
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/login');
    }

    // Profile Information
    public function showUser()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    /**
     * Maintenance Section
     */

    public function maintenance() {
        return view('maintenance.index');
    }
}
 