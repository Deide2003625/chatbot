<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    // Afficher le formulaire de mot de passe oublié
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Envoyer l'email de réinitialisation
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('status', 'Un email de réinitialisation a été envoyé à votre adresse email.');
        }

        return back()->withErrors(['email' => 'Une erreur est survenue. Veuillez réessayer.']);
    }

    // Afficher le formulaire de réinitialisation
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Réinitialiser le mot de passe
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset($request->all(), function ($user, $password) {
            $user->password = $password; // Le modèle va hasher automatiquement
            $user->setRememberToken(Str::random(60));
            $user->save();
        });

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Votre mot de passe a été réinitialisé avec succès !');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Le lien de réinitialisation est invalide ou a expiré.']);
    }
}
