<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function client()
    {
        $user = Auth::user();
        $favorites = $user->favorites()->with('pme')->latest()->take(5)->get();
        $favoritesCount = $user->favorites()->count();
        $visitsCount = $user->visits()->count();
        $messagesCount = $user->receivedMessages()->where('read', false)->count();
        $requestsCount = $user->serviceRequests()->count();
        $recentRequests = $user->serviceRequests()->with(['pme', 'service'])->latest()->take(3)->get();

        return view('dashboard.client.index', compact('favorites', 'favoritesCount', 'visitsCount', 'messagesCount', 'requestsCount', 'recentRequests'));
    }

    public function profilePage()
    {
        $user = Auth::user();
        $requestsCount = $user->serviceRequests()->count();
        $favoritesCount = $user->favorites()->count();
        $reviewsCount = $user->reviews()->count();
        $visitsCount = $user->visits()->count();

        $recentRequests = $user->serviceRequests()->with(['pme', 'service'])->latest()->take(5)->get();

        return view('dashboard.client.profile', compact('user', 'requestsCount', 'favoritesCount', 'reviewsCount', 'visitsCount', 'recentRequests'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'avatar_url' => ['nullable', 'string'],
            'avatar_file' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $data['avatar'] = asset('storage/' . $path);
        } elseif ($request->filled('avatar_url')) {
            $avatarInput = trim($request->input('avatar_url'));
            if (preg_match('/^data:image\/(\w+);base64,/', $avatarInput, $type)) {
                $dataImg = substr($avatarInput, strpos($avatarInput, ',') + 1);
                $dataImg = base64_decode($dataImg);
                $fileName = 'avatars/avatar_' . uniqid() . '.' . strtolower($type[1]);
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $dataImg);
                $data['avatar'] = asset('storage/' . $fileName);
            } else {
                $data['avatar'] = $avatarInput;
            }
        }

        unset($data['avatar_url'], $data['avatar_file']);

        $user->update($data);

        return redirect()->route('client.profile')->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}
