<?php

namespace App\Http\Controllers;

use App\Models\PatientGuide;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientGuideController extends Controller
{
    /**
     * La bibliothèque des guides : ceux de tout l’hôpital d’abord, puis service par service.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $service = (string) $request->query('service');
        $type = (string) $request->query('type');

        $guides = PatientGuide::downloadable()->with('service')
            ->when($q, fn ($query) => $query->whereAny(['title', 'title_ar', 'description', 'description_ar'], 'like', "%{$q}%"))
            ->when($service, fn ($query) => $query->whereHas('service', fn ($owner) => $owner->where('slug', $service)))
            ->when(in_array($type, PatientGuide::TYPES, true), fn ($query) => $query->where('type', $type))
            ->orderBy('title')
            ->get();

        return view('pages.guides', [
            'guides' => $guides,
            'groups' => $guides->sortBy(fn (PatientGuide $guide): string => $guide->service?->name ?? '')->groupBy(fn (PatientGuide $guide): int => $guide->service_id ?? 0),
            'services' => Service::whereIn('id', PatientGuide::downloadable()->select('service_id'))->orderBy('name')->get(),
            'q' => $q,
            'service' => $service,
            'type' => $type,
        ]);
    }
}
