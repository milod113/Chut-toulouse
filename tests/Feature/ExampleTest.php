<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_pages_respond(): void
    {
        foreach (['/', '/services', '/services/cardiologie', '/professionnels', '/etablissements', '/actualites', '/recherche?q=card'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
