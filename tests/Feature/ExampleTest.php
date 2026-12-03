<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_pages_render(): void
    {
        $this->seed();

        foreach (['/', '/services', '/services/cardiologie', '/professionnels', '/etablissements', '/etablissements/chu-dr-tidjani-damerdji', '/actualites', '/recherche?q=cardio', '/a-propos'] as $url) {
            $this->get($url)->assertOk()->assertSee('Tlemcen');
        }
    }
}
