<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller {
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        // DEBUG: Log des données reçues
        \Log::info('Login attempt', [
            'email' => $request->email,
            'password_length' => strlen($request->password ?? ''),
            'has_remember' => $request->has('remember'),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        $credentials = $request->only('email', 'password');
        
        // DEBUG: Vérifier les credentials
        \Log::info('Credentials check', [
            'email' => $credentials['email'] ?? 'missing',
            'password_provided' => !empty($credentials['password'] ?? ''),
            'password_length' => strlen($credentials['password'] ?? '')
        ]);

        if (Auth::attempt($credentials)) {
            \Log::info('Login successful', ['email' => $credentials['email']]);
            $request->session()->regenerate();
            $role = Auth::user()->role;
            return redirect($role === 'admin' ? route('admin.dashboard') : route('client.dashboard'));
        }

        // DEBUG: Échec de connexion
        \Log::warning('Login failed', [
            'email' => $credentials['email'] ?? 'missing',
            'reason' => 'Auth::attempt() returned false'
        ]);

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        // DEBUG: Log inscription
        \Log::info('Registration attempt', [
            'name' => $request->name,
            'email' => $request->email,
            'password_length' => strlen($request->password ?? ''),
            'password_confirmation' => $request->password_confirmation ?? 'missing'
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // CORRECT: Ne pas hasher manuellement, le modèle le fait automatiquement
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // Le modèle va hasher automatiquement
            'role' => 'client',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        \Log::info('User created', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role
        ]);

        Auth::login($user);

        \Log::info('Auto-login after registration', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        return redirect()->route('client.dashboard')->with('success', 'Inscription réussie !');
    }
}
