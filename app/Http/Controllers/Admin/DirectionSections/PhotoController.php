<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Http\Controllers\Admin\Concerns\ManagesGallery;
use App\Models\Direction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PhotoController extends SectionController
{
    use ManagesGallery;

    protected string $section = 'photos';

    protected string $label = 'Galerie';

    protected function fields(Direction $direction): array
    {
        return $this->galleryFields($direction);
    }

    public function store(Request $request, Direction $direction): RedirectResponse
    {
        return $this->storePhotos($request, $direction);
    }
}
