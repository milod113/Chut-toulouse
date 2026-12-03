<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\PatientGuide;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DemoGuideSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PatientGuideTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        $this->seed();
        $this->service = Service::where('slug', 'cardiologie')->firstOrFail();
    }

    public function test_administrator_publishes_guides_listed_and_filtered_by_service(): void
    {
        $this->asAdmin()->post('/admin/guides', ['title' => 'Papiers à apporter', 'type' => 'Hospitalisation', 'file' => $this->pdf()])->assertSessionHasNoErrors();
        $this->post('/admin/guides', ['title' => 'Épreuve d’effort', 'title_ar' => 'اختبار الجهد', 'type' => 'Préparer un examen', 'service_id' => $this->service->id, 'file_ar' => $this->pdf()])->assertSessionHasNoErrors();

        $this->get('/guides-patients')->assertOk()->assertSeeInOrder(['Pour tous les patients', 'Papiers à apporter', 'Cardiologie', 'Épreuve d’effort']);
        $this->get('/guides-patients?service=cardiologie')->assertSee('Épreuve d’effort')->assertDontSee('Papiers à apporter');
        $this->get('/guides-patients?type=Hospitalisation')->assertSee('Papiers à apporter')->assertDontSee('Épreuve d’effort');
        $this->get('/guides-patients?q=introuvable')->assertSee('Aucun guide ne correspond');
        $this->get('/services/cardiologie')->assertSee('Épreuve d’effort');
        $this->withSession(['locale' => 'ar'])->get('/guides-patients')->assertSee('اختبار الجهد')->assertSee('التحضير لفحص');
    }

    public function test_replacing_and_deleting_a_guide_removes_its_files(): void
    {
        $this->asAdmin()->post('/admin/guides', ['title' => 'Guide', 'type' => 'Formulaire', 'file' => $this->pdf()]);
        $guide = PatientGuide::firstOrFail();
        $first = $guide->file;

        $this->put("/admin/guides/{$guide->id}", ['title' => 'Guide', 'type' => 'Formulaire', 'file' => $this->pdf()])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($first);

        $this->delete("/admin/guides/{$guide->id}");
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_requires_a_pdf_and_rejects_other_files(): void
    {
        $this->asAdmin()->post('/admin/guides', ['title' => 'Guide', 'type' => 'Formulaire'])->assertSessionHasErrors('file');
        $this->post('/admin/guides', ['title' => 'Guide', 'type' => 'Formulaire', 'file' => UploadedFile::fake()->create('virus.php', 10)])->assertSessionHasErrors('file');
        $this->post("/admin/services/{$this->service->slug}/guides", ['title' => 'Guide', 'type' => 'Formulaire'])->assertSessionHasErrors('file');
        $this->assertSame(0, PatientGuide::count());
    }

    public function test_a_chief_guide_waits_for_approval(): void
    {
        $chief = User::factory()->create();
        $chief->forceFill(['service_id' => $this->service->id])->save();

        $this->actingAs($chief)->post("/admin/services/{$this->service->slug}/guides", ['title' => 'Après la coronarographie', 'type' => 'Après une intervention', 'file' => $this->pdf()])->assertSessionHasNoErrors();

        $this->assertSame(0, PatientGuide::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->get('/admin/guides')->assertForbidden();

        ChangeRequest::pending()->get()->each->approve();

        Storage::disk('public')->assertExists(PatientGuide::firstOrFail()->file);
        $this->get('/guides-patients')->assertSee('Après la coronarographie');
    }

    public function test_example_guides_are_marked_and_removable(): void
    {
        $this->seed(DemoGuideSeeder::class);
        $this->seed(DemoGuideSeeder::class);

        $this->assertSame(5, PatientGuide::count());
        $this->assertStringStartsWith('%PDF', Storage::disk('public')->get(PatientGuide::firstOrFail()->file));

        $this->artisan('app:remove-demo')->assertSuccessful();

        $this->assertSame(0, PatientGuide::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_screens_open(): void
    {
        $this->seed(DemoGuideSeeder::class);
        $this->asAdmin();

        foreach (['/admin/guides', '/admin/guides/create', '/admin/guides/'.PatientGuide::value('id').'/edit', '/admin/services/cardiologie/guides', '/admin/services/cardiologie/guides/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->create('guide.pdf', 40, 'application/pdf');
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }
}
