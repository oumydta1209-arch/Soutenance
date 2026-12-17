<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Support\Facades\Auth;

class VisitController extends Controller
{
    public function index()
    {
        $visits = Auth::user()->visits()->with('pme')->latest('visited_at')->get();

        return view('dashboard.client.visits', compact('visits'));
    }

    public function destroy(Visit $visit)
    {
        if ($visit->client_id !== Auth::id()) {
            abort(403);
        }

        $visit->delete();

        return back()->with('success', 'Retiré de votre historique.');
    }
}
