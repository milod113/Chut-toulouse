<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
use App\Models\Notice;
use App\Models\Photo;
use App\Models\Practitioner;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DemoCardiologySeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_the_default_seeding_invents_no_people_or_notices(): void
    {
        $this->assertSame([0, 0, 0, 0], [Practitioner::count(), Notice::count(), Announcement::count(), ContactMessage::count()]);
        $this->assertSame(0, Service::doesntHave('units')->count());
    }

    public function test_fills_every_section_once_with_marked_examples(): void
    {
        $this->seed(DemoSeeder::class);
        $counts = fn (): array => [Practitioner::count(), Notice::count(), Photo::count(), ContactMessage::count(), ChangeRequest::count()];
        $first = $counts();

        $this->seed(DemoSeeder::class);

        $this->assertSame($first, $counts());
        $this->assertNotContains(0, $first);
        $this->assertSame(Practitioner::count(), Practitioner::where('first_name', DemoSeeder::MARKER)->count());
        $this->get('/services/cardiologie')->assertOk()->assertSee('[Exemple] Chef de service');
        $this->get('/directions/direction-generale')->assertOk()->assertSee('[Exemple] Directeur');
        $this->get('/appels-d-offres')->assertOk()->assertSee('[Exemple] Fourniture de consommables');
    }

    public function test_the_full_cardiology_demo_is_removed_and_restores_what_it_changed(): void
    {
        $service = Service::where('slug', 'cardiologie')->firstOrFail();
        $before = $service->only(['description', 'chief_id', 'location', 'beds', 'banner']);
        $unitsBefore = $service->units()->pluck('description', 'id')->all();
        $actsBefore = $service->acts()->count();

        $this->seed(DemoSeeder::class);
        $this->seed(DemoCardiologySeeder::class);
        $this->seed(DemoCardiologySeeder::class);

        $this->assertSame(17, $service->practitioners()->count());
        $this->assertSame(0, $service->practitioners()->where('first_name', 'like', DemoSeeder::MARKER.'%')->count());
        $this->assertSame(3, $service->photos()->count());
        $this->get('/services/cardiologie')->assertOk()->assertSee('Karim Bensalem')->assertSee('Épreuve d’effort')->assertSee('Galerie photos');

        $this->artisan('app:remove-demo')->assertSuccessful();

        $service->refresh();
        $this->assertSame(0, $service->practitioners()->count());
        $this->assertSame($before, $service->only(array_keys($before)));
        $this->assertSame($unitsBefore, $service->units()->pluck('description', 'id')->all());
        $this->assertSame($actsBefore, $service->acts()->count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_removing_examples_keeps_real_records(): void
    {
        $service = Service::where('slug', 'cardiologie')->firstOrFail();
        $real = $service->practitioners()->create(['first_name' => 'Personne', 'last_name' => 'Saisie', 'category' => 'Médical']);
        $this->seed(DemoSeeder::class);

        $this->artisan('app:remove-demo')->assertSuccessful();

        $this->assertSame([$real->id], Practitioner::pluck('id')->all());
        $this->assertSame([0, 0, 0, 0, 0, 0], [Notice::count(), Photo::count(), Announcement::count(), ContactMessage::count(), ChangeRequest::count(), User::count()]);
        $this->assertSame(0, Service::whereNotNull('location')->count());
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertGreaterThan(0, $service->units()->count());
    }
}
