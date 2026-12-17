<?php

namespace App\Http\Controllers;

use App\Models\Pme;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()->favorites()->with('pme')->latest()->get();

        return view('dashboard.client.favorites', compact('favorites'));
    }

    /**
     * Ajoute ou retire une PME des favoris du client connecté.
     */
    public function toggle(Pme $pme)
    {
        $favorite = Auth::user()->favorites()->where('pme_id', $pme->id)->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Retiré de vos favoris.';
        } else {
            Auth::user()->favorites()->create(['pme_id' => $pme->id]);
            $message = 'Ajouté à vos favoris.';
        }

        return back()->with('success', $message);
    }
}
