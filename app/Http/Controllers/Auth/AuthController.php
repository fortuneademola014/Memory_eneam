<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\StudentRegistry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($credentials['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'matricule';
        $identity = $field === 'email' ? mb_strtolower($login) : mb_strtoupper($login);

        if (Auth::attempt([$field => $identity, 'password' => $credentials['password'], 'is_active' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(Auth::user()->homeRoute());
        }

        return back()
            ->withErrors(['login' => 'Identifiants incorrects ou compte désactivé.'])
            ->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['matricule' => mb_strtoupper(trim((string) $request->input('matricule')))]);
        $data = $request->validate([
            'matricule' => ['required', 'regex:/^(?:\d{8}|ENEAM-\d{4}-\d{4})$/', 'exists:student_registry,matricule', 'unique:users,matricule'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'matricule.exists' => 'Ce matricule ne figure pas dans la base officielle des étudiants de l’ENEAM.',
            'matricule.unique' => 'Un compte existe déjà pour ce matricule.',
            'email.unique' => 'Cette adresse e-mail est déjà associée à un compte.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $student = StudentRegistry::where('matricule', $data['matricule'])->firstOrFail();
        $user = User::create([
            'name' => trim($student->prenoms.' '.$student->nom),
            'email' => mb_strtolower($data['email']),
            'matricule' => $student->matricule,
            'role' => 'etudiant',
            'filiere_id' => $student->filiere
                ? Filiere::whereRaw('LOWER(name) = ?', [mb_strtolower($student->filiere)])
                    ->orWhere('slug', Str::slug($student->filiere))
                    ->value('id')
                : null,
            'password' => $data['password'],
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('catalogue')->with('toast', 'Compte créé avec succès.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
