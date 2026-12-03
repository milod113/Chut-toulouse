<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Http\Controllers\Admin\OwnerSectionController;
use App\Models\Direction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class SectionController extends OwnerSectionController
{
    protected string $area = 'directions';

    /**
     * @return array<string, array{label: string, rules: array<mixed>, type?: string, options?: array<mixed>, rtl?: bool, suggestions?: list<string>}>
     */
    abstract protected function fields(Direction $direction): array;

    /**
     * @return array<int, string>
     */
    protected function unitOptions(Direction $direction): array
    {
        return $direction->units()->pluck('name', 'id')->all();
    }

    /**
     * @return array<int, string>
     */
    protected function memberOptions(Direction $direction): array
    {
        return $direction->members()->get()->pluck('full_name', 'id')->all();
    }

    public function index(Direction $direction): View
    {
        return $this->listing($direction);
    }

    public function create(Direction $direction): View
    {
        return $this->blank($direction);
    }

    public function store(Request $request, Direction $direction): RedirectResponse
    {
        return $this->add($request, $direction);
    }

    public function edit(Request $request, Direction $direction, string $record): View
    {
        return $this->editRecord($request, $direction, $record);
    }

    public function update(Request $request, Direction $direction, string $record): RedirectResponse
    {
        return $this->change($request, $direction, $record);
    }

    public function destroy(Request $request, Direction $direction, string $record): RedirectResponse
    {
        return $this->remove($request, $direction, $record);
    }
}
