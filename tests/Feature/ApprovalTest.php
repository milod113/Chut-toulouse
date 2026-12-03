<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApprovalTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    private User $chief;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        $this->service = Service::create(['name' => 'Cardiologie', 'slug' => 'cardiologie', 'description' => 'Ancien texte']);
        $this->chief = User::factory()->chiefOf($this->service)->create();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_keeps_the_site_unchanged_until_an_administrator_approves(): void
    {
        $this->actingAs($this->chief)->put('/admin/services/cardiologie', ['description' => 'Nouveau texte'])->assertSessionHasNoErrors();

        $this->get('/services/cardiologie')->assertSee('Ancien texte')->assertDontSee('Nouveau texte');
        $change = ChangeRequest::firstOrFail();
        $this->assertSame(['description' => 'Nouveau texte'], $change->payload);

        $this->actingAs($this->admin)->get('/admin/demandes')->assertSee('Ancien texte')->assertSee('Nouveau texte');
        $this->post(route('admin.changes.approve', $change))->assertRedirect(route('admin.changes.index'));

        $this->get('/services/cardiologie')->assertSee('Nouveau texte');
        $this->assertSame('approved', $change->fresh()->status);
    }

    public function test_replaces_the_pending_request_when_the_chief_edits_again(): void
    {
        $this->actingAs($this->chief);
        $this->put('/admin/services/cardiologie', ['description' => 'Premier essai']);
        $this->get('/admin/services/cardiologie/edit')->assertSee('Premier essai');
        $this->put('/admin/services/cardiologie', ['description' => 'Second essai']);

        $this->assertSame(['description' => 'Second essai'], ChangeRequest::sole()->payload);

        $this->put('/admin/services/cardiologie', ['description' => 'Ancien texte']);
        $this->assertDatabaseCount('change_requests', 0);
    }

    public function test_publishes_an_uploaded_file_only_after_approval(): void
    {
        $this->actingAs($this->chief)->post('/admin/services/cardiologie/publications', [
            'title' => 'Étude', 'authors' => 'A', 'year' => 2026,
            'pdf' => UploadedFile::fake()->create('etude.pdf', 20, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $change = ChangeRequest::sole();
        Storage::disk('local')->assertExists($change->files['pdf']);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertDatabaseCount('publications', 0);
        $this->get(route('admin.changes.file', [$change, 'pdf']))->assertOk();

        $this->actingAs($this->admin)->post(route('admin.changes.approve', $change));

        Storage::disk('public')->assertExists($this->service->publications()->sole()->pdf);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_deletes_nothing_when_a_deletion_is_refused(): void
    {
        $unit = $this->service->units()->create(['name' => 'Unité']);

        $this->actingAs($this->chief)->delete("/admin/services/cardiologie/units/{$unit->id}");
        $this->assertModelExists($unit);

        $this->actingAs($this->admin)->post(route('admin.changes.reject', ChangeRequest::sole()), ['reason' => 'À garder']);

        $this->assertModelExists($unit);
        $this->actingAs($this->chief)->get('/admin/demandes')->assertSee('Refusée')->assertSee('À garder');
    }

    public function test_hides_a_person_immediately_when_the_chief_withdraws_them(): void
    {
        $person = $this->service->practitioners()->create(['first_name' => 'A', 'last_name' => 'B', 'role' => 'Interne', 'is_visible' => true]);

        $this->actingAs($this->chief)->put("/admin/services/cardiologie/practitioners/{$person->id}", [
            'category' => 'Médical', 'first_name' => 'A', 'last_name' => 'B', 'role' => 'Résident',
        ])->assertSessionHasNoErrors();

        $this->assertFalse($person->fresh()->is_visible);
        $this->assertSame('Interne', $person->fresh()->role);
    }

    public function test_rejects_a_request_whose_record_no_longer_exists(): void
    {
        $unit = $this->service->units()->create(['name' => 'Unité']);
        $this->actingAs($this->chief)->put("/admin/services/cardiologie/units/{$unit->id}", ['name' => 'Autre', 'sort_order' => 1]);
        $unit->delete();

        $this->actingAs($this->admin)->post(route('admin.changes.approve', ChangeRequest::sole()));

        $this->assertSame('rejected', ChangeRequest::sole()->status);
    }

    public function test_does_not_let_a_chief_approve_or_touch_another_service_requests(): void
    {
        $this->actingAs($this->chief)->put('/admin/services/cardiologie', ['description' => 'Nouveau']);
        $change = ChangeRequest::sole();

        $this->post(route('admin.changes.approve', $change))->assertForbidden();

        $other = User::factory()->chiefOf(Service::create(['name' => 'Urologie', 'slug' => 'urologie']))->create();
        $this->actingAs($other)->delete(route('admin.changes.cancel', $change))->assertForbidden();
        $this->get('/admin/demandes')->assertDontSee('Nouveau');
        $this->assertModelExists($change);
    }
}
