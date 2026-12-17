<?php

namespace App\Http\Controllers;

use App\Models\Pme;
use App\Models\Report;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Enregistre un signalement (PME, Service ou Avis).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'reportable_type' => ['required', 'string', 'in:pme,service,review'],
            'reportable_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1500'],
        ]);

        $modelClass = match ($data['reportable_type']) {
            'pme' => Pme::class,
            'service' => Service::class,
            'review' => Review::class,
        };

        $item = $modelClass::find($data['reportable_id']);

        if (!$item) {
            return back()->with('error', "L'élément signalé est introuvable.");
        }

        // Vérification anti-auto-signalement si applicable
        if ($data['reportable_type'] === 'pme' && $item->user_id === Auth::id()) {
            return back()->with('error', "Vous ne pouvez pas signaler votre propre entreprise.");
        }

        Report::create([
            'reporter_id' => Auth::id(),
            'reportable_type' => $modelClass,
            'reportable_id' => $item->id,
            'reason' => $data['reason'],
            'description' => $data['description'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Votre signalement a bien été reçu. Notre équipe de modération va examiner la situation.');
    }
}

