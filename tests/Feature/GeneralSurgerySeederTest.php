<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeneralSurgerySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_units_and_acts_without_inventing_people_or_publications(): void
    {
        $this->seed();
        $service = Service::where('slug', 'chirurgie-generale')->firstOrFail();

        $this->assertSame([5, 6, 0, 0, 0], [
            $service->units()->count(), $service->acts()->count(), $service->practitioners()->count(),
            $service->works()->count(), $service->publications()->count(),
        ]);
        $this->get('/services/chirurgie-generale')->assertSeeInOrder(['Consultation de chirurgie', 'Bloc opératoire', 'Appendicectomie']);
    }

    public function test_seeding_again_keeps_what_was_edited(): void
    {
        $this->seed();
        $service = Service::where('slug', 'chirurgie-generale')->firstOrFail();
        $service->update(['description' => 'Texte du chef']);
        $service->units()->firstOrFail()->update(['name' => 'Unité renommée']);

        $this->seed();

        $this->assertSame('Texte du chef', $service->fresh()->description);
        $this->assertSame(5, $service->units()->count());
    }
}
