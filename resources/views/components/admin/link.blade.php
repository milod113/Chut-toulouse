@props(['destinations', 'value' => null])
@php($known = array_key_exists((string) $value, $destinations))
<x-admin.field name="link" label="Page du site à ouvrir" type="select" :options="$destinations" :value="$known ? $value : null" />
<x-admin.field name="custom_url" label="Ou une autre adresse (https://… ou /…)" :value="$known ? null : $value" dir="ltr" />
<p class="admin-help">Choisissez une page dans la liste, ou laissez la liste sur « — » et saisissez une adresse.</p>
