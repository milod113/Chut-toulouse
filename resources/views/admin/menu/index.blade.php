@extends('layouts.admin')
@section('title', 'Menu')

@section('content')
<div class="admin-head">
    <h1>Menu principal</h1>
    <a href="{{ route('admin.menu-items.create') }}" class="btn btn--primary">Ajouter une rubrique</a>
</div>
<p>Une rubrique contient des colonnes, et chaque colonne des liens. Les trois premières rubriques apparaissent aussi en bas du site.</p>

@forelse ($sections as $section)
    <section class="admin-card admin-menu">
        <div class="admin-menu__line">
            <h2>{{ $section->label }}</h2>
            <x-admin.actions resource="menu-items" :model="$section" />
        </div>
        @foreach ($section->children as $column)
            <div class="admin-menu__column">
                <div class="admin-menu__line">
                    <h3>{{ $column->label }}</h3>
                    <x-admin.actions resource="menu-items" :model="$column" />
                </div>
                <ul>
                    @foreach ($column->children as $link)
                        <li class="admin-menu__line">
                            <span>{{ $link->label }} <bdi dir="ltr">{{ $link->url }}</bdi></span>
                            <x-admin.actions resource="menu-items" :model="$link" />
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('admin.menu-items.create', ['parent' => $column->id]) }}">Ajouter un lien dans « {{ $column->label }} »</a>
            </div>
        @endforeach
        <p><a href="{{ route('admin.menu-items.create', ['parent' => $section->id]) }}">Ajouter une colonne dans « {{ $section->label }} »</a></p>
    </section>
@empty
    <p>Le menu est vide.</p>
@endforelse

<div class="admin-head admin-subtitle">
    <h2>Liens de la barre du haut</h2>
    <a href="{{ route('admin.menu-items.create', ['location' => 'top']) }}" class="btn btn--primary">Ajouter un lien</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead><tr><th>Position</th><th>Libellé</th><th>Ouvre</th><th></th></tr></thead>
        <tbody>
            @forelse ($topLinks as $link)
                <tr>
                    <td>{{ $link->sort_order }}</td>
                    <td>{{ $link->label }}</td>
                    <td><bdi dir="ltr">{{ $link->url }}</bdi></td>
                    <td><x-admin.actions resource="menu-items" :model="$link" /></td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun lien pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
