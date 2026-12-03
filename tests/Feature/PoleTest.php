<?php

namespace Tests\Feature;

use App\Models\Pole;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_seeding_turns_each_former_pole_text_into_a_pole(): void
    {
        $this->assertSame(7, Pole::count());
        $this->assertSame('Chirurgie', Service::where('slug', 'chirurgie-generale')->firstOrFail()->pole->name);
        $this->assertNotNull(Pole::where('name', 'Chirurgie')->value('name_ar'));
    }

    public function test_administrator_creates_a_pole_and_places_a_new_service_in_it(): void
    {
        $this->asAdmin()->post('/admin/poles', ['name' => 'Pédiatrie', 'name_ar' => 'طب الأطفال', 'sort_order' => 0])->assertSessionHasNoErrors();
        $pole = Pole::where('name', 'Pédiatrie')->firstOrFail();

        $this->get('/admin/services/create')->assertSee('Pédiatrie');
        $this->post('/admin/services', ['name' => 'Néonatologie', 'pole_id' => $pole->id])->assertSessionHasNoErrors();

        $service = Service::where('name', 'Néonatologie')->firstOrFail();
        $this->assertSame(['Pédiatrie', 'طب الأطفال'], [$service->category, $service->category_ar]);
        $this->get('/services')->assertSeeInOrder(['Pédiatrie', 'Néonatologie', 'Cancérologie']);
        $this->get('/services?pole=pediatrie')->assertSee('/services/neonatologie')->assertDontSee('/services/cardiologie');
        $this->get('/admin/services?pole='.$pole->id)->assertSee('Néonatologie')->assertDontSee('Cardiologie');
    }

    public function test_renaming_a_pole_renames_it_on_its_services(): void
    {
        $pole = Pole::where('name', 'Chirurgie')->firstOrFail();

        $this->asAdmin()->put("/admin/poles/{$pole->id}", ['name' => 'Chirurgie et urgences', 'sort_order' => 1])->assertSessionHasNoErrors();

        $this->get('/services/chirurgie-generale')->assertSee('Chirurgie et urgences');
    }

    public function test_a_pole_with_services_cannot_be_deleted_and_names_stay_unique(): void
    {
        $pole = Pole::where('name', 'Chirurgie')->firstOrFail();
        $this->asAdmin();

        $this->delete("/admin/poles/{$pole->id}")->assertSessionHas('status');
        $this->assertModelExists($pole);

        $this->post('/admin/poles', ['name' => 'Chirurgie', 'sort_order' => 1])->assertSessionHasErrors('name');

        $empty = Pole::create(['name' => 'Vide', 'slug' => 'vide']);
        $this->delete("/admin/poles/{$empty->id}");
        $this->assertModelMissing($empty);
    }

    public function test_a_service_chief_can_neither_manage_poles_nor_move_the_service(): void
    {
        $service = Service::where('slug', 'cardiologie')->firstOrFail();
        $chief = User::factory()->create();
        $chief->forceFill(['service_id' => $service->id])->save();

        $this->actingAs($chief)->get('/admin/poles')->assertForbidden();
        $this->put('/admin/services/cardiologie', ['pole_id' => Pole::where('name', 'Chirurgie')->value('id'), 'description' => 'Texte']);

        $this->assertSame('Cœur et vaisseaux', $service->fresh()->category);
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }
}
