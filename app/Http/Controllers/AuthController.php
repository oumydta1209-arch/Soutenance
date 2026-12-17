<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterClientRequest;
use App\Http\Requests\RegisterPmeRequest;
use App\Models\Pme;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Notifications\NewUserRegistered;
use Illuminate\Support\Facades\Notification as FacadeNotification;

class AuthController extends Controller
{
    // ---------- Formulaires ----------

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ---------- Inscription ----------

    public function registerClient(RegisterClientRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'client',
            'status' => 'active',
        ]);

        Auth::login($user);

        // Notify all admins about the new registration
        $admins = User::where('role', 'admin')->get();
        FacadeNotification::send($admins, new NewUserRegistered($user));

        return redirect()->route('dashboard.client')
            ->with('success', 'Compte créé avec succès ! Vérifiez votre boîte mail pour confirmer votre adresse.');
    }

    public function registerPme(RegisterPmeRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->company_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'pme',
                // Une PME démarre "en attente" de validation par un administrateur
                'status' => 'pending',
            ]);

            Pme::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'sector' => $request->sector,
                'region' => $request->region,
                'ninea' => $request->ninea,
                'whatsapp' => $request->whatsapp,
                'website' => $request->website,
                'description' => $request->description,
                'address' => $request->address,
                'intervention_zone' => $request->intervention_zone,
                'ninea' => $request->filled('ninea') ? trim($request->ninea) : null,
                'lat' => $request->lat,
                'lng' => $request->lng,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => "Une erreur est survenue lors de l'inscription."]);
        }

        Auth::login($user);

        // Notify all admins about the new PME registration
        $admins = User::where('role', 'admin')->get();
        FacadeNotification::send($admins, new NewUserRegistered($user));

        return redirect()->route('dashboard.pme')
            ->with('success', 'Compte entreprise créé avec succès ! Il sera visible publiquement après validation par un administrateur.');
    }

    // ---------- Connexion ----------

    public function login(LoginRequest $request)
    {
        $this->checkTooManyFailedAttempts($request);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $credentials = [$loginField => $request->login, 'password' => $request->password];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'login' => "Identifiants incorrects.",
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->isSuspended()) {
            Auth::logout();
            return back()->withErrors(['login' => 'Votre compte a été suspendu par un administrateur.']);
        }

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pme' => redirect()->route('dashboard.pme'),
            default => redirect()->route('dashboard.client'),
        };
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    // ---------- Anti brute-force ----------

    protected function checkTooManyFailedAttempts($request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'login' => "Trop de tentatives. Réessayez dans {$seconds} secondes.",
        ]);
    }

    protected function throttleKey($request): string
    {
        return Str::transliterate(Str::lower($request->input('login')).'|'.$request->ip());
    }
}
