@extends('admin.layout')
@section('title', $r['label'])
@section('heading', $r['label'])
@section('actions')
    <a href="{{ route('admin.resource.create', $r['key']) }}" class="btn btn--primary">+ Ajouter</a>
@endsection

@section('content')
<div class="panel">
    <form method="get" class="toolbar">
        <input type="search" name="q" value="{{ $q }}" placeholder="Rechercher…">
        <button type="submit" class="btn btn--small">Rechercher</button>
        @if ($q)<a href="{{ route('admin.resource.index', $r['key']) }}" class="muted">Effacer</a>@endif
        <span class="toolbar__count muted">{{ $items->total() }} élément(s)</span>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    @foreach ($r['columns'] as $col)
                        <th>{{ $r['fields'][$col]['label'] ?? $col }}</th>
                    @endforeach
                    <th class="table__actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @foreach ($r['columns'] as $col)
                            @php $field = $r['fields'][$col]; $value = $item->{$col}; @endphp
                            <td data-label="{{ $field['label'] }}">
                                @switch($field['type'])
                                    @case('image')
                                        @if ($value)<img src="{{ asset($value) }}" alt="" class="thumb">@else<span class="muted">—</span>@endif
                                        @break
                                    @case('checkbox')
                                        <span @class(['badge', 'badge--on' => $value])>{{ $value ? 'Oui' : 'Non' }}</span>
                                        @break
                                    @case('select')
                                        {{ $options[$col][$value] ?? '—' }}
                                        @break
                                    @case('icon')
                                        <x-icon :name="$value" :size="22" />
                                        @break
                                    @case('date')
                                        {{ $value?->format('d/m/Y') }}
                                        @break
                                    @default
                                        {{ \Illuminate\Support\Str::limit((string) $value, 60) }}
                                @endswitch
                            </td>
                        @endforeach
                        <td class="table__actions">
                            <a href="{{ route('admin.resource.edit', [$r['key'], $item->id]) }}" class="btn btn--small">Modifier</a>
                            <form method="post" action="{{ route('admin.resource.destroy', [$r['key'], $item->id]) }}" onsubmit="return confirm('Supprimer définitivement cet élément ?')">
                                @csrf @method('delete')
                                <button type="submit" class="btn btn--small btn--danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($r['columns']) + 1 }}" class="muted">Aucun élément.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links('partials.pagination') }}
</div>
@endsection
