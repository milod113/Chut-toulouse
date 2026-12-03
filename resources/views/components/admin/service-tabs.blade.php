@props(['service'])
<x-admin.tabs area="services" :owner="$service" :sections="['units' => 'Unités', 'practitioners' => 'Personnel', 'acts' => 'Actes', 'works' => 'Travaux', 'publications' => 'Publications', 'photos' => 'Galerie', 'guides' => 'Guides patients']" />
