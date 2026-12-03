<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Http\Controllers\Admin\Concerns\DefinesGuideFields;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GuideController extends SectionController
{
    use DefinesGuideFields;

    protected string $section = 'guides';

    protected string $label = 'Guides patients';

    protected function fields(Service $service): array
    {
        return $this->guideFields();
    }

    protected function columns(): array
    {
        return [
            'Titre' => fn (Model $guide): mixed => $guide->title,
            'Type' => fn (Model $guide): mixed => $guide->type,
            'Fichiers' => fn (Model $guide): mixed => implode(' + ', array_filter([$guide->file ? 'français' : null, $guide->file_ar ? 'arabe' : null])),
        ];
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $this->requireOnePdf($request);

        return parent::store($request, $service);
    }
}
