<?php

namespace Tests\Feature;

use App\Models\Practitioner;
use App\Models\Service;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ServiceDetailsTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->service = Service::create(['name' => 'Cardiologie', 'slug' => 'cardiologie']);
    }

    #[TestWith(['units'])]
    #[TestWith(['practitioners'])]
    #[TestWith(['acts'])]
    #[TestWith(['works'])]
    #[TestWith(['publications'])]
    public function test_reserves_each_service_section_to_administrators(string $section): void
    {
        $this->get("/admin/services/cardiologie/{$section}")->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get("/admin/services/cardiologie/{$section}")->assertForbidden();

        $this->actingAs(User::factory()->admin()->create());
        $this->get("/admin/services/cardiologie/{$section}")->assertOk();
        $this->get("/admin/services/cardiologie/{$section}/create")->assertOk();
    }

    public function test_publishes_everything_an_administrator_adds_to_a_service(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $base = '/admin/services/cardiologie';

        $this->post("{$base}/units", ['name' => 'Rythmologie', 'sort_order' => 0])->assertSessionHasNoErrors();
        $unit = $this->service->units()->firstOrFail();

        $this->post("{$base}/practitioners", [
            'category' => 'Médical', 'first_name' => 'Amina', 'last_name' => 'Exemple', 'role' => 'Maître de conférences',
            'unit_id' => $unit->id, 'is_visible' => '1', 'photo' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertSessionHasNoErrors();
        $person = $this->service->practitioners()->firstOrFail();

        $this->put("{$base}/units/{$unit->id}", ['name' => 'Rythmologie', 'sort_order' => 0, 'chief_id' => $person->id])->assertSessionHasNoErrors();
        $this->put($base, ['name' => 'Cardiologie', 'chief_id' => $person->id, 'beds' => 20])->assertSessionHasNoErrors();
        $this->post("{$base}/acts", ['name' => 'Échocardiographie', 'preparation' => 'Aucune'])->assertSessionHasNoErrors();
        $this->post("{$base}/works", ['title' => 'Registre', 'type' => Work::TYPES[0], 'status' => Work::STATUSES[0]])->assertSessionHasNoErrors();
        $this->post("{$base}/publications", [
            'title' => 'Étude locale', 'authors' => 'A. Exemple', 'year' => 2026,
            'pdf' => UploadedFile::fake()->create('etude.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists($person->photo);
        Storage::disk('public')->assertExists($this->service->publications()->firstOrFail()->pdf);

        $this->get('/services/cardiologie')->assertSeeInOrder(['Chef de service', 'Amina Exemple', 'Rythmologie', 'Échocardiographie', 'Registre', 'Étude locale']);
        $this->withSession(['locale' => 'ar'])->get('/services/cardiologie')->assertSee('رئيس المصلحة');
    }

    public function test_lists_the_staff_by_category_in_both_languages(): void
    {
        foreach ([['Autre', 'Secrétaire médicale', 'Trois'], ['Paramédical', 'Instrumentiste', 'Deux'], ['Médical', 'Résident', 'Un']] as [$category, $role, $name]) {
            $this->service->practitioners()->create(['category' => $category, 'role' => $role, 'first_name' => 'Agent', 'last_name' => $name, 'is_visible' => true]);
        }

        $this->get('/services/cardiologie')->assertSeeInOrder(['Personnel médical', 'Agent Un', 'Personnel paramédical', 'Agent Deux', 'Autre personnel', 'Agent Trois']);
        $this->withSession(['locale' => 'ar'])->get('/services/cardiologie')->assertSeeInOrder(['الطاقم الطبي', 'طبيب مقيم', 'السلك شبه الطبي']);
    }

    public function test_rejects_an_unknown_staff_category(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/services/cardiologie/practitioners', ['first_name' => 'A', 'last_name' => 'B', 'category' => 'Inconnue'])
            ->assertSessionHasErrors('category');
    }

    public function test_shows_each_arabic_mission_on_its_own_line_without_cutting_letters(): void
    {
        $this->service->update(['missions_ar' => 'العلاج المبرمج
التكوين المتواصل']);

        $this->withSession(['locale' => 'ar'])->get('/services/cardiologie')
            ->assertSee('<li>العلاج المبرمج</li>', false)
            ->assertSee('<li>التكوين المتواصل</li>', false);
    }

    public function test_hides_a_staff_member_who_has_not_agreed_to_be_shown(): void
    {
        $person = $this->service->practitioners()->create(['first_name' => 'Nom', 'last_name' => 'Masque']);
        $this->service->update(['chief_id' => $person->id]);

        $this->get('/services/cardiologie')->assertOk()->assertDontSee('Masque');
        $this->get('/professionnels')->assertDontSee('Masque');
        $this->get('/recherche?q=Masque')->assertDontSee('Nom Masque');
    }

    public function test_refuses_a_chief_or_a_record_from_another_service(): void
    {
        $other = Service::create(['name' => 'Urologie', 'slug' => 'urologie']);
        $outsider = Practitioner::create(['first_name' => 'A', 'last_name' => 'B', 'service_id' => $other->id]);
        $unit = $other->units()->create(['name' => 'Autre']);
        $this->actingAs(User::factory()->admin()->create());

        $this->put('/admin/services/cardiologie', ['name' => 'Cardiologie', 'chief_id' => $outsider->id])->assertSessionHasErrors('chief_id');
        $this->post('/admin/services/cardiologie/acts', ['name' => 'Acte', 'unit_id' => $unit->id])->assertSessionHasErrors('unit_id');
        $this->get("/admin/services/cardiologie/units/{$unit->id}/edit")->assertNotFound();
        $this->delete("/admin/services/cardiologie/units/{$unit->id}")->assertNotFound();
    }

    public function test_rejects_a_publication_file_that_is_not_a_pdf(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/services/cardiologie/publications', [
                'title' => 'T', 'authors' => 'A', 'year' => 2026,
                'pdf' => UploadedFile::fake()->create('page.html', 5, 'text/html'),
            ])
            ->assertSessionHasErrors('pdf');
    }

    public function test_removes_the_files_when_a_service_is_deleted(): void
    {
        $path = UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')->store('publications', 'public');
        $this->service->publications()->create(['title' => 'T', 'authors' => 'A', 'year' => 2026, 'pdf' => $path]);

        $this->actingAs(User::factory()->admin()->create())->delete('/admin/services/cardiologie');

        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseCount('publications', 0);
    }
}
