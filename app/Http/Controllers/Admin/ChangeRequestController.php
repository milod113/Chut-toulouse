<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChangeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChangeRequestController extends Controller
{
    /**
     * L’administrateur voit toutes les demandes ; les autres comptes voient les leurs.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ChangeRequest::with('service', 'direction', 'user')
            ->when($user->cannot('admin'), fn ($q) => $user->service_id
                ? $q->where('service_id', $user->service_id)
                : $q->where('direction_id', $user->direction_id));

        return view('admin.changes.index', [
            'pending' => (clone $query)->pending()->oldest('id')->get(),
            'reviewed' => $query->where('status', '!=', 'pending')->latest('reviewed_at')->take(20)->get(),
        ]);
    }

    public function approve(ChangeRequest $change): RedirectResponse
    {
        abort_unless($change->isPending(), 409);

        return redirect()->route('admin.changes.index')->with('status', $change->approve()
            ? 'Demande approuvée : la modification est en ligne.'
            : 'L’élément concerné n’existe plus : la demande a été refusée.');
    }

    public function reject(Request $request, ChangeRequest $change): RedirectResponse
    {
        abort_unless($change->isPending(), 409);

        $change->reject($request->validate(['reason' => ['nullable', 'string', 'max:255']])['reason'] ?? null);

        return redirect()->route('admin.changes.index')->with('status', 'Demande refusée.');
    }

    public function cancel(ChangeRequest $change): RedirectResponse
    {
        Gate::authorize('manage-change', $change);
        abort_unless($change->isPending(), 409);

        $change->delete();

        return redirect()->route('admin.changes.index')->with('status', 'Demande annulée.');
    }

    public function file(ChangeRequest $change, string $field): StreamedResponse
    {
        Gate::authorize('manage-change', $change);
        $path = $change->files[$field] ?? null;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
