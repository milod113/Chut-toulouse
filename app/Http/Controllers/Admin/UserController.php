<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Direction;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Comptes des chefs de service et des directions. Les comptes administrateurs ne se gèrent qu’en ligne de commande.
 */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::with('service', 'direction')->where('is_admin', false)->orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        return $this->form(new User);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save(new User, $this->validated($request, new User));

        return redirect()->route('admin.users.index')->with('status', 'Compte : ajout enregistré.');
    }

    public function edit(User $user): View
    {
        $this->ensureNotAdministrator($user);

        return $this->form($user);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureNotAdministrator($user);
        $this->save($user, $this->validated($request, $user));

        return redirect()->route('admin.users.index')->with('status', 'Compte : modification enregistrée.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureNotAdministrator($user);
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Compte : suppression effectuée.');
    }

    private function ensureNotAdministrator(User $user): void
    {
        abort_if($user->is_admin, 404);
    }

    private function form(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'services' => Service::orderBy('name')->pluck('name', 'id'),
            'directions' => Direction::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'service_id' => ['nullable', 'required_without:direction_id', 'prohibits:direction_id', 'exists:services,id'],
            'direction_id' => ['nullable', 'exists:directions,id'],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', Password::min(10)],
        ], messages: [
            'service_id.required_without' => 'Choisissez un service ou une direction.',
            'service_id.prohibits' => 'Choisissez un service ou une direction, pas les deux.',
        ], attributes: ['name' => 'Nom', 'email' => 'Adresse e-mail', 'service_id' => 'Service', 'direction_id' => 'Direction', 'password' => 'Mot de passe']);

        return [...$data, 'service_id' => $data['service_id'] ?? null, 'direction_id' => $data['direction_id'] ?? null];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function save(User $user, array $data): void
    {
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        } else {
            // Un nouveau mot de passe annule les connexions « Rester connecté ».
            $user->setRememberToken(Str::random(60));
        }

        $user->forceFill([...$data, 'email' => Str::lower($data['email'])])->save();
    }
}
