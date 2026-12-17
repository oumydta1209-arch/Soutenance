<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate(['identity' => ['required', 'string']]);

        $identity = trim($request->input('identity'));
        $normalizedPhone = $this->normalizePhone($identity);

        $user = filter_var($identity, FILTER_VALIDATE_EMAIL)
            ? User::where('email', $identity)->first()
            : User::where('phone', $normalizedPhone)->first();

        if (! $user) {
            return back()->withInput()->withErrors(['identity' => 'Aucun compte trouvé avec cet email ou ce numéro de téléphone.']);
        }

        $code = random_int(100000, 999999);

        DB::table('password_resets')->where('email', $user->email)->orWhere('phone', $user->phone)->delete();
        DB::table('password_resets')->insert([
            'user_id' => $user->id,
            'email' => $user->email,
            'phone' => $user->phone,
            'token' => Hash::make($code),
            'created_at' => now(),
        ]);

        Mail::raw("Bonjour {$user->name},\n\nVotre code de réinitialisation est : {$code}\n\nCe code expire dans 60 minutes.\n\nSi vous n'avez pas demandé cette réinitialisation, ignorez ce message.", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Code de réinitialisation de votre mot de passe');
        });

        return redirect()->route('password.verify')
            ->with('status', 'Un code de vérification a été envoyé à votre adresse email.');
    }

    public function showVerifyCodeForm()
    {
        return view('auth.verify-code');
    }

    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'identity' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ]);

        $identity = trim($request->input('identity'));
        $normalizedPhone = $this->normalizePhone($identity);
        $user = filter_var($identity, FILTER_VALIDATE_EMAIL)
            ? User::where('email', $identity)->first()
            : User::where('phone', $normalizedPhone)->first();

        if (! $user) {
            return back()->withInput()->withErrors(['identity' => 'Aucun compte trouvé avec cet email ou ce numéro de téléphone.']);
        }

        $reset = DB::table('password_resets')->where('user_id', $user->id)->first();

        if (! $reset || ! Hash::check($request->code, $reset->token) || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            return back()->withInput()->withErrors(['code' => 'Code invalide ou expiré.']);
        }

        session(['password_reset_user_id' => $user->id]);

        return redirect()->route('password.reset')->with('status', 'Code valide. Choisissez votre nouveau mot de passe.');
    }

    public function showResetForm()
    {
        if (! session('password_reset_user_id')) {
            return redirect()->route('password.request')->withErrors(['identity' => 'Veuillez d’abord demander un code de réinitialisation.']);
        }

        return view('auth.reset-password');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $userId = session('password_reset_user_id');

        if (! $userId) {
            return redirect()->route('password.request')->withErrors(['identity' => 'Veuillez d’abord demander un code de réinitialisation.']);
        }

        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('password.request')->withErrors(['identity' => 'Impossible de trouver votre compte.']);
        }

        $user->forceFill(['password' => Hash::make($request->password)])->save();

        DB::table('password_resets')->where('user_id', $user->id)->delete();
        session()->forget('password_reset_user_id');

        return redirect()->route('login')->with('success', 'Mot de passe réinitialisé avec succès. Vous pouvez vous connecter.');
    }

    private function normalizePhone(string $value): string
    {
        $digits = preg_replace('/[^0-9]/', '', $value);

        if (str_starts_with($digits, '221')) {
            return substr($digits, 3);
        }

        if (str_starts_with($digits, '00221')) {
            return substr($digits, 5);
        }

        return $digits;
    }
}
