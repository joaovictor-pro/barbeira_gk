<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Se já está logado, redirecionar para dashboard
        if (Auth::check()) {
            if (Auth::user()->isAdmin() || Auth::user()->isBarber()) {
                return redirect('/admin/dashboard');
            }
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email é obrigatório',
            'email.email' => 'Email inválido',
            'password.required' => 'Senha é obrigatória',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Permitir apenas admin e barbeiro
            if ($user->isAdmin() || $user->isBarber()) {
                $request->session()->regenerate();
                return redirect()->intended('/admin/dashboard');
            }
            
            // Se não é admin ou barbeiro, fazer logout
            Auth::logout();
            return back()->withErrors([
                'email' => 'Acesso restrito. Apenas administradores e barbeiros podem acessar.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email ou senha inválidos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Desconectado com sucesso!');
    }
}