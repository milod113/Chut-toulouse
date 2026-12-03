<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Http\Controllers\Admin\Concerns\ManagesGallery;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PhotoController extends SectionController
{
    use ManagesGallery;

    protected string $section = 'photos';

    protected string $label = 'Galerie';

    protected function fields(Service $service): array
    {
        return $this->galleryFields($service);
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        return $this->storePhotos($request, $service);
    }
}
