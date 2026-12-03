<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'statut' => ['nullable', Rule::in(ContactMessage::STATUSES)],
            'nature' => ['nullable', Rule::in(ContactMessage::TYPES)],
        ]);

        return view('admin.messages.index', [
            'messages' => ContactMessage::with('service')
                ->when($filters['statut'] ?? null, fn ($q, string $status) => $q->where('status', $status))
                ->when($filters['nature'] ?? null, fn ($q, string $type) => $q->where('type', $type))
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function show(ContactMessage $message): View
    {
        return view('admin.messages.show', ['message' => $message]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $message->update($request->validate([
            'status' => ['required', Rule::in(ContactMessage::STATUSES)],
            'note' => ['nullable', 'string', 'max:3000'],
        ]));

        return redirect()->route('admin.messages.show', $message)->with('status', 'Suivi enregistré.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message supprimé.');
    }
}
