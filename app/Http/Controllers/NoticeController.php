<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(Request $request): View
    {
        $kind = (string) $request->route('kind');
        [$active, $past] = Notice::with('direction')->where('kind', $kind)->latest('id')->get()
            ->partition(fn (Notice $notice): bool => $notice->isActive());

        // En cours : la date la plus proche d’abord. Passés : les plus récents d’abord.
        $date = fn (Notice $notice): string => ($notice->deadline ?? $notice->starts_on)?->toDateString() ?? '9999-12-31';

        return view('pages.notices', [
            'kind' => $kind,
            'active' => $active->sortBy($date),
            'past' => $past->sortByDesc($date)->take(30),
        ]);
    }
}
