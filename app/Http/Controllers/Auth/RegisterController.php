<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        // Logique d'inscription de l'utilisateur
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:utilisateurs',
            'sexe' => 'required|in:masculin,feminin',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            'mot_de_passe_confirmation' => 'required|string',
            'date_naissance' => 'required|date',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required' => "L'adresse e-mail est obligatoire.",
            'email.email' => "L'adresse e-mail doit être valide.",
            'email.unique' => "Cette adresse e-mail est déjà utilisée.",
            'mot_de_passe.required' => 'Le mot de passe est obligatoire.',
            'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'mot_de_passe.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.date' => 'La date de naissance doit être une date valide.',
            'sexe.required' => 'Le sexe est obligatoire.',
            'mot_de_passe_confirmation.required' => 'La confirmation du mot de passe est obligatoire.',
            'sexe.in' => 'Le sexe doit être masculin, féminin ou autre.',
        ]);

        // Création de l'utilisateur dans la base de données
        $utilisateur = Utilisateur::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'sexe' => $validated['sexe'],
            'mot_de_passe' => bcrypt($validated['mot_de_passe']),
            'date_naissance' => $validated['date_naissance'],
            'date_inscription' => now(),
            'statut' => true,
            'photo' => 'default.png', // Valeur par défaut pour la photo
            'id_role' => 1, // Rôle par défaut (lecteur)
            'id_langue' => 1, // Langue par défaut (français)
        ]);

        // Redirection après l'inscription

        return redirect()->route('login')->with('success', "Votre compte a été créée avec succès. Vous pouvez maintenant vous connecter.");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.'
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Vérifier si l'utilisateur est actif (si votre modèle a un champ statut)
            if (Auth::user()->statut === false) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte est désactivé.',
                ]);
            }

            return redirect()->intended('/')
                ->with('success', 'Connexion réussie ! Bienvenue sur Trésors du Bénin.');
        }

        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Les identifiants fournis sont incorrects.',
            ]);
    }
}
