<?php

namespace Tests\Feature;

use App\Models\CoreValue;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValuesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_shows_the_vision_commitments_and_values_awaiting_validation(): void
    {
        $this->get('/nos-valeurs')
            ->assertOk()
            ->assertSee('en cours de validation')
            ->assertSeeInOrder(['chaque patient est accueilli', 'Nos engagements envers les patients', 'Nos valeurs au quotidien', 'Accueil', 'Équité'])
            ->assertSee('aria-current="page"', false)
            ->assertSee('data-print', false)
            ->assertSee('data-contrast', false);
        $this->withSession(['locale' => 'ar'])->get('/nos-valeurs')->assertSee('رؤيتنا وقيمنا')->assertSee('الإنصاف');
    }

    public function test_administrator_adds_hides_and_validates(): void
    {
        $this->asAdmin()->post('/admin/core-values', ['name' => 'Innovation', 'behaviours' => "Premier geste\r\n\r\nSecond geste", 'icon' => 'search', 'sort_order' => 9, 'is_visible' => '1'])->assertSessionHasNoErrors();
        $value = CoreValue::where('name', 'Innovation')->firstOrFail();
        $this->assertSame(['Premier geste', 'Second geste'], $value->behaviourList());
        $this->get('/nos-valeurs')->assertSee('Second geste');

        $this->put("/admin/core-values/{$value->id}", ['name' => 'Innovation', 'behaviours' => 'Premier geste', 'icon' => 'search', 'sort_order' => 9]);
        $this->get('/nos-valeurs')->assertDontSee('Premier geste');

        $this->put('/admin/pages/nos-valeurs', ['title' => 'Nos valeurs', 'content' => 'Texte validé', 'is_validated' => '1'])->assertSessionHasNoErrors();
        $this->get('/nos-valeurs')->assertSee('Texte validé')->assertDontSee('en cours de validation');
    }

    public function test_admin_screens_open_and_stay_closed_to_a_service_chief(): void
    {
        $this->asAdmin();

        foreach (['/admin/core-values', '/admin/core-values/create', '/admin/core-values/'.CoreValue::value('id').'/edit'] as $url) {
            $this->get($url)->assertOk();
        }

        $chief = User::factory()->create();
        $chief->forceFill(['service_id' => Service::value('id')])->save();
        $this->actingAs($chief)->get('/admin/core-values')->assertForbidden();
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }
}
