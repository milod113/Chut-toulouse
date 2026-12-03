@props(['direction'])
<x-admin.tabs area="directions" :owner="$direction" :sections="['units' => 'Organisation', 'members' => 'Équipe', 'news' => 'Actualités', 'documents' => 'Documents', 'photos' => 'Galerie', 'tenders' => 'Appels d’offres', 'competitions' => 'Concours et recrutement', 'trainings' => 'Formations et stages', 'events' => 'Agenda']" />
