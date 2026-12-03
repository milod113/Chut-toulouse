<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use Illuminate\View\View;

class DirectionController extends Controller
{
    public function index(): View
    {
        return view('pages.directions.index', ['directions' => Direction::orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function show(Direction $direction): View
    {
        $direction->load([
            'units.head',
            'members' => fn ($query) => $query->where('is_visible', true),
            'news' => fn ($query) => $query->limit(6),
            'documents',
            'photos',
        ]);

        return view('pages.directions.show', ['direction' => $direction]);
    }
}
