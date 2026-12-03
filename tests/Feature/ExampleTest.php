<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_home_page_shows_the_wayfinding_board(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Où', false);
        $response->assertSee('Rechercher un service médical');
        $response->assertSee('Vos démarches');
        $response->assertSee('Nos établissements');
    }

    public function test_the_home_page_renders_without_content(): void
    {
        foreach (['home_cards', 'quick_links', 'articles', 'services', 'establishments'] as $table) {
            DB::table($table)->delete();
        }

        $this->get('/')->assertStatus(200);
    }
}
