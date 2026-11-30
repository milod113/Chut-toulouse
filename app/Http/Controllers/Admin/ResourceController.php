<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Contrôleur CRUD générique piloté par config/admin.php.
 */
class ResourceController extends Controller
{
    private function resource(string $resource): array
    {
        $config = config("admin.resources.$resource");
        abort_unless($config, 404);

        return $config + ['key' => $resource];
    }

    private function find(array $r, string $id): Model
    {
        return $r['model']::findOrFail($id);
    }

    public function index(Request $request, string $resource)
    {
        $r = $this->resource($resource);
        $q = trim((string) $request->query('q'));

        $items = $r['model']::query()
            ->when($q !== '' && ! empty($r['search']), function ($query) use ($r, $q) {
                $query->where(function ($w) use ($r, $q) {
                    foreach ($r['search'] as $field) {
                        $w->orWhere($field, 'like', "%{$q}%");
                    }
                });
            })
            ->orderBy(...($r['order'] ?? ['id', 'desc']))
            ->paginate(20)
            ->withQueryString();

        return view('admin.resource.index', [
            'r' => $r,
            'items' => $items,
            'q' => $q,
            'options' => $this->selectOptions($r),
        ]);
    }

    public function create(string $resource)
    {
        $r = $this->resource($resource);
        $item = new $r['model'];
        if (array_key_exists('is_active', $r['fields'])) {
            $item->is_active = true;
        }

        return view('admin.resource.form', ['r' => $r, 'item' => $item, 'options' => $this->selectOptions($r)]);
    }

    public function store(Request $request, string $resource)
    {
        $r = $this->resource($resource);
        $item = new $r['model'];
        $this->fill($request, $r, $item);
        $item->save();

        return redirect()->route('admin.resource.index', $resource)
            ->with('status', 'Élément ajouté.');
    }

    public function edit(string $resource, string $id)
    {
        $r = $this->resource($resource);

        return view('admin.resource.form', ['r' => $r, 'item' => $this->find($r, $id), 'options' => $this->selectOptions($r)]);
    }

    public function update(Request $request, string $resource, string $id)
    {
        $r = $this->resource($resource);
        $item = $this->find($r, $id);
        $this->fill($request, $r, $item);
        $item->save();

        return redirect()->route('admin.resource.index', $resource)
            ->with('status', 'Modifications enregistrées.');
    }

    public function destroy(string $resource, string $id)
    {
        $r = $this->resource($resource);
        $item = $this->find($r, $id);

        foreach ($r['fields'] as $name => $field) {
            if ($field['type'] === 'image') {
                $this->deleteUpload($item->{$name});
            }
        }
        $item->delete();

        return redirect()->route('admin.resource.index', $resource)
            ->with('status', 'Élément supprimé.');
    }

    /**
     * Valide la requête et remplit le modèle.
     */
    private function fill(Request $request, array $r, Model $item): void
    {
        $rules = [];
        foreach ($r['fields'] as $name => $field) {
            $rules[$name] = match ($field['type']) {
                'image' => 'nullable|image|max:4096',
                'checkbox' => 'nullable',
                default => $field['rules'] ?? 'nullable',
            };
        }
        // Unicité du slug
        if (isset($r['fields']['slug'])) {
            $table = $item->getTable();
            $rules['slug'] .= "|unique:{$table},slug" . ($item->exists ? ",{$item->id}" : '');
        }

        $data = $request->validate($rules);

        foreach ($r['fields'] as $name => $field) {
            switch ($field['type']) {
                case 'checkbox':
                    $item->{$name} = $request->boolean($name);
                    break;

                case 'image':
                    if ($request->boolean("{$name}_remove")) {
                        $this->deleteUpload($item->{$name});
                        $item->{$name} = null;
                    }
                    if ($request->hasFile($name)) {
                        $this->deleteUpload($item->{$name});
                        $file = $request->file($name);
                        $filename = Str::uuid() . '.' . $file->guessExtension();
                        $file->move(public_path('uploads'), $filename);
                        $item->{$name} = 'uploads/' . $filename;
                    }
                    break;

                case 'html':
                    $item->{$name} = $this->cleanHtml($data[$name] ?? null);
                    break;

                case 'number':
                    $item->{$name} = $data[$name] ?? 0;
                    break;

                default:
                    $item->{$name} = ($data[$name] ?? null) === '' ? null : ($data[$name] ?? null);
            }
        }

        // Slug automatique à partir du nom / titre
        if (isset($r['fields']['slug']) && blank($item->slug)) {
            $base = Str::slug($item->name ?? $item->title ?? Str::random(6));
            $slug = $base;
            $i = 2;
            while ($r['model']::where('slug', $slug)->where('id', '!=', $item->id ?? 0)->exists()) {
                $slug = "{$base}-{$i}";
                $i++;
            }
            $item->slug = $slug;
        }
    }

    /**
     * N'autorise qu'un HTML simple et retire les attributs dangereux.
     */
    private function cleanHtml(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $html = strip_tags($html, '<p><br><strong><b><em><i><u><a><ul><ol><li><h2><h3><h4><blockquote><code><img>');
        $html = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*\2/i', '$1="#"', $html);

        return $html;
    }

    /**
     * Ne supprime que les fichiers envoyés via l'admin (dossier public/uploads).
     */
    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            File::delete(public_path($path));
        }
    }

    private function selectOptions(array $r): array
    {
        $options = [];
        foreach ($r['fields'] as $name => $field) {
            if ($field['type'] === 'select') {
                $options[$name] = isset($field['relation'])
                    ? ['' => '—'] + $field['relation']::orderBy($field['relation_label'])->pluck($field['relation_label'], 'id')->all()
                    : $field['options'];
            }
        }

        return $options;
    }
}
