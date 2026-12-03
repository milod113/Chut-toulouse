<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ChiefAccessTest extends TestCase
{
    use RefreshDatabase;

    private Service $own;

    private Service $other;

    private User $chief;

    protected function setUp(): void
    {
        parent::setUp();

        $this->own = Service::create(['name' => 'Cardiologie', 'slug' => 'cardiologie']);
        $this->other = Service::create(['name' => 'Urologie', 'slug' => 'urologie']);
        $this->chief = User::factory()->chiefOf($this->own)->create();
    }

    public function test_signs_in_a_chief_and_opens_their_service(): void
    {
        $this->post('/admin/connexion', ['email' => $this->chief->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertRedirect(route('admin.services.edit', $this->own));
        $this->get('/admin/services/cardiologie/edit')->assertOk()->assertDontSee('name="chief_id"', false)->assertDontSee('Comptes');
        $this->get('/admin/services/cardiologie/units/create')->assertOk();
    }

    #[TestWith(['/admin/services/urologie/edit'])]
    #[TestWith(['/admin/services/urologie/practitioners'])]
    #[TestWith(['/admin/services/urologie/publications/create'])]
    #[TestWith(['/admin/services'])]
    #[TestWith(['/admin/services/create'])]
    #[TestWith(['/admin/pages'])]
    #[TestWith(['/admin/articles'])]
    #[TestWith(['/admin/practitioners'])]
    #[TestWith(['/admin/establishments'])]
    #[TestWith(['/admin/users'])]
    public function test_forbids_a_chief_everything_outside_their_service(string $url): void
    {
        $this->actingAs($this->chief)->get($url)->assertForbidden();
    }

    public function test_forbids_a_chief_to_change_another_service_or_delete_their_own(): void
    {
        $this->actingAs($this->chief);

        $this->put('/admin/services/urologie', ['description' => 'Intrus'])->assertForbidden();
        $this->post('/admin/services/urologie/units', ['name' => 'Intrus', 'sort_order' => 0])->assertForbidden();
        $this->delete('/admin/services/cardiologie')->assertForbidden();
        $this->post('/admin/users', [])->assertForbidden();

        $this->assertNull($this->other->fresh()->description);
        $this->assertModelExists($this->own);
    }

    public function test_ignores_the_reserved_fields_sent_by_a_chief(): void
    {
        $this->actingAs($this->chief)
            ->put('/admin/services/cardiologie', ['name' => 'Autre nom', 'category' => 'Autre', 'description' => 'Nouvelle description'])
            ->assertSessionHasNoErrors();

        ChangeRequest::firstOrFail()->approve();
        $service = $this->own->fresh();
        $this->assertSame(['Cardiologie', null, 'Nouvelle description'], [$service->name, $service->category, $service->description]);
    }

    public function test_removes_access_when_the_service_no_longer_exists(): void
    {
        $this->own->delete();

        $this->actingAs($this->chief->fresh())->get('/admin')->assertForbidden();
    }

    public function test_administrator_creates_a_chief_account_that_is_not_an_administrator(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/users', ['name' => 'Chef', 'email' => 'Chef@Example.com', 'service_id' => $this->other->id, 'password' => 'motdepasse-long', 'is_admin' => '1'])
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'chef@example.com')->firstOrFail();
        $this->assertFalse((bool) $user->is_admin);
        $this->assertSame($this->other->id, $user->service_id);
        $this->assertTrue(Hash::check('motdepasse-long', $user->password));
    }

    public function test_does_not_let_the_account_screen_touch_an_administrator(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->get("/admin/users/{$admin->id}/edit")->assertNotFound();
        $this->delete("/admin/users/{$admin->id}")->assertNotFound();
        $this->assertModelExists($admin);
    }

    public function test_changes_their_own_password_only_with_the_current_one(): void
    {
        $this->actingAs($this->chief);
        $new = ['password' => 'nouveau-mot-de-passe', 'password_confirmation' => 'nouveau-mot-de-passe'];

        $this->put('/admin/mot-de-passe', [...$new, 'current_password' => 'faux'])->assertSessionHasErrors('current_password');
        $this->put('/admin/mot-de-passe', [...$new, 'current_password' => 'password'])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('nouveau-mot-de-passe', $this->chief->fresh()->password));
    }
}
