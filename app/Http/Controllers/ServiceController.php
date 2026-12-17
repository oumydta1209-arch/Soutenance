<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use App\Support\SectorTemplates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function store(ServiceRequest $request)
    {
        $pme = Auth::user()->pme;

        $data = $request->validated();
        $data['extra_fields'] = $this->extractExtraFields($request, $pme->sector);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('services', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->input('image');
        }

        unset($data['image_file']);

        $pme->services()->create($data);

        return back()->with('success', 'Service publié avec succès.');
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $this->authorizeOwnership($service);

        $data = $request->validated();
        $data['extra_fields'] = $this->extractExtraFields($request, $service->pme->sector);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('services', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->input('image');
        }

        unset($data['image_file']);

        $service->update($data);

        return back()->with('success', 'Service mis à jour avec succès.');
    }

    public function duplicate(Service $service)
    {
        $this->authorizeOwnership($service);

        $newService = $service->replicate();
        $newService->title = $service->title . ' (Copie)';
        $newService->save();

        return back()->with('success', 'Service dupliqué avec succès. Vous pouvez maintenant le modifier.');
    }

    public function destroy(Service $service)
    {
        $this->authorizeOwnership($service);

        $service->delete();

        return back()->with('success', 'Service supprimé.');
    }

    /**
     * Vérifie que la PME connectée est bien propriétaire du service.
     */
    protected function authorizeOwnership(Service $service): void
    {
        if ($service->pme_id !== Auth::user()->pme?->id) {
            abort(403, "Vous n'êtes pas autorisé à modifier ce service.");
        }
    }

    /**
     * Ne conserve que les champs dynamiques attendus pour le secteur de la PME.
     */
    protected function extractExtraFields(Request $request, ?string $sector): array
    {
        $expectedFields = SectorTemplates::fieldsForSector($sector);
        $extra = [];

        foreach ($expectedFields as $key => $definition) {
            if ($request->filled("extra.$key")) {
                $extra[$key] = $request->input("extra.$key");
            }
        }

        return $extra;
    }
}
