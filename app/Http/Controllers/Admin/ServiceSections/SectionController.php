<?php

namespace App\Http\Controllers\Admin\ServiceSections;

use App\Http\Controllers\Admin\OwnerSectionController;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class SectionController extends OwnerSectionController
{
    protected string $area = 'services';

    /**
     * @return array<string, array{label: string, rules: array<mixed>, type?: string, options?: array<mixed>, rtl?: bool, suggestions?: list<string>}>
     */
    abstract protected function fields(Service $service): array;

    /**
     * @return array<int, string>
     */
    protected function unitOptions(Service $service): array
    {
        return $service->units()->pluck('name', 'id')->all();
    }

    /**
     * @return array<int, string>
     */
    protected function staffOptions(Service $service): array
    {
        return $service->practitioners()->orderBy('last_name')->get()->pluck('full_name', 'id')->all();
    }

    public function index(Service $service): View
    {
        return $this->listing($service);
    }

    public function create(Service $service): View
    {
        return $this->blank($service);
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        return $this->add($request, $service);
    }

    public function edit(Request $request, Service $service, string $record): View
    {
        return $this->editRecord($request, $service, $record);
    }

    public function update(Request $request, Service $service, string $record): RedirectResponse
    {
        return $this->change($request, $service, $record);
    }

    public function destroy(Request $request, Service $service, string $record): RedirectResponse
    {
        return $this->remove($request, $service, $record);
    }
}
