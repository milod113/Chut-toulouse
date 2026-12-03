<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_lists_every_service_under_its_pole_with_its_location(): void
    {
        Service::where('slug', 'cardiologie')->update(['location' => 'Pavillon B']);

        $this->get('/services')
            ->assertOk()
            ->assertSeeInOrder(['Cancérologie', 'Oncologie médicale', 'Chirurgie', 'Chirurgie générale', 'Cœur et vaisseaux', 'Cardiologie', 'Pavillon B'])
            ->assertSee('href="#pole-medecine"', false);
    }

    public function test_hides_a_chief_who_has_not_agreed_to_appear(): void
    {
        $service = Service::where('slug', 'cardiologie')->firstOrFail();
        $chief = $service->practitioners()->create(['first_name' => 'Nom', 'last_name' => 'Confidentiel', 'category' => 'Médical', 'is_visible' => false]);
        $service->update(['chief_id' => $chief->id]);

        $this->get('/services')->assertDontSee('Confidentiel');
    }

    public function test_searches_the_description_and_filters_by_pole(): void
    {
        $this->get('/services?q=grossesses')->assertSee('Gynécologie-obstétrique')->assertDontSee('/services/neurochirurgie')->assertSee('Voir tous les services');
        $this->get('/services?categorie=Médecine')->assertSee('Dermatologie')->assertDontSee('/services/cardiologie');
        $this->get('/services?q=introuvable')->assertSee('Aucun service ne correspond');
    }
}
