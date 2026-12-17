<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Pme;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Un client publie (ou met à jour) son avis sur une PME.
     * La contrainte unique (client_id, pme_id) garantit un seul avis par PME.
     */
    public function store(ReviewRequest $request, Pme $pme)
    {
        $pme->reviews()->updateOrCreate(
            ['client_id' => Auth::id()],
            $request->validated()
        );

        return back()->with('success', 'Votre avis a été publié avec succès.');
    }

    /**
     * La PME répond publiquement à un avis client sur son propre profil.
     */
    public function reply(Request $request, Review $review)
    {
        // Sécurité : seule la PME concernée peut répondre à cet avis
        if ($review->pme_id !== Auth::user()->pme->id) {
            abort(403, "Vous n'êtes pas autorisé à répondre à cet avis.");
        }

        $request->validate([
            'reply' => ['required', 'string', 'max:1000'],
        ]);

        $review->update(['reply' => $request->reply]);

        return back()->with('success', 'Votre réponse a été publiée.');
    }
}
