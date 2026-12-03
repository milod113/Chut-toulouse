<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\Direction;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DirectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class DirectionTest extends TestCase
{
    use RefreshDatabase;

    private Direction $direction;

    private User $manager;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        $this->direction = Direction::create(['name' => 'Ressources humaines', 'slug' => 'rh']);
        $this->manager = User::factory()->managerOf($this->direction)->create();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_publishes_everything_an_administrator_adds_to_a_direction(): void
    {
        $this->actingAs($this->admin);
        $base = '/admin/directions/rh';

        $this->post("{$base}/units", ['name' => 'Bureau des carrières', 'sort_order' => 0])->assertSessionHasNoErrors();
        $this->post("{$base}/members", ['first_name' => 'Agent', 'last_name' => 'Exemple', 'is_visible' => '1'])->assertSessionHasNoErrors();
        $member = $this->direction->members()->sole();
        $this->put($base, ['name' => 'Ressources humaines', 'sort_order' => 1, 'director_id' => $member->id])->assertSessionHasNoErrors();
        $this->post("{$base}/news", ['title' => 'Avis interne', 'published_at' => '2026-12-01', 'content' => 'Texte <script>alert(1)</script>'])->assertSessionHasNoErrors();
        $this->post("{$base}/documents", ['title' => 'Note de service', 'type' => 'Note', 'year' => 2026, 'file' => UploadedFile::fake()->create('n.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();
        $this->post("{$base}/photos", ['album' => 'Journée portes ouvertes', 'images' => [UploadedFile::fake()->image('a.png', 3000, 2000), UploadedFile::fake()->image('b.jpg')]])->assertSessionHasNoErrors();

        $this->assertSame(2, $this->direction->photos()->count());
        [$width] = getimagesizefromstring(Storage::disk('public')->get($this->direction->photos()->reorder('id')->firstOrFail()->image));
        $this->assertSame(1600, $width);

        $this->get('/directions/rh')->assertSeeInOrder(['Agent Exemple', 'Bureau des carrières', 'Avis interne', 'Note de service', 'Journée portes ouvertes'])
            ->assertDontSee('<script>alert(1)</script>', false);
        $this->get('/actualites')->assertSee('Avis interne');

        foreach (['units', 'members', 'news', 'documents', 'photos'] as $section) {
            $this->get("{$base}/{$section}")->assertOk();
            $this->get("{$base}/{$section}/create")->assertOk();
            $this->get("{$base}/{$section}/{$this->direction->{$section}()->firstOrFail()->id}/edit")->assertOk();
        }
    }

    public function test_waits_for_approval_before_publishing_what_a_direction_submits(): void
    {
        $this->actingAs($this->manager);
        $this->get('/admin')->assertRedirect(route('admin.directions.edit', $this->direction));

        $this->post('/admin/directions/rh/news', ['title' => 'Concours', 'published_at' => '2026-12-01', 'content' => 'Texte'])->assertSessionHasNoErrors();
        $this->post('/admin/directions/rh/photos', ['album' => 'Visite', 'images' => [UploadedFile::fake()->image('a.jpg')]])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('articles', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->get('/admin/demandes')->assertSee('Concours');

        $this->actingAs($this->admin);
        ChangeRequest::oldest('id')->get()->each(fn (ChangeRequest $change) => $this->post(route('admin.changes.approve', $change)));

        $this->get('/directions/rh')->assertSee('Concours')->assertSee('Visite');
        Storage::disk('public')->assertExists($this->direction->photos()->sole()->image);
    }

    public function test_does_not_report_a_change_when_a_news_item_is_saved_unchanged(): void
    {
        $article = $this->direction->news()->create(['title' => 'T', 'published_at' => '2026-12-01', 'content' => 'Texte']);

        $this->actingAs($this->manager)->put("/admin/directions/rh/news/{$article->id}", ['title' => 'T', 'published_at' => '2026-12-01', 'content' => 'Texte']);

        $this->assertDatabaseCount('change_requests', 0);
    }

    #[TestWith(['/admin/directions/autre/edit'])]
    #[TestWith(['/admin/directions/autre/documents'])]
    #[TestWith(['/admin/services/urologie/edit'])]
    #[TestWith(['/admin/directions'])]
    #[TestWith(['/admin/messages'])]
    #[TestWith(['/admin/users'])]
    public function test_forbids_a_direction_account_everything_outside_its_direction(string $url): void
    {
        Direction::create(['name' => 'Autre', 'slug' => 'autre']);
        Service::create(['name' => 'Urologie', 'slug' => 'urologie']);

        $this->actingAs($this->manager)->get($url)->assertForbidden();
    }

    public function test_keeps_the_requests_of_services_and_directions_apart(): void
    {
        $service = Service::create(['name' => 'Urologie', 'slug' => 'urologie']);
        $chief = User::factory()->chiefOf($service)->create();
        $this->actingAs($this->manager)->put('/admin/directions/rh', ['description' => 'Texte de la direction']);

        $this->actingAs($chief)->get('/admin/demandes')->assertDontSee('Texte de la direction');
        $this->delete(route('admin.changes.cancel', ChangeRequest::sole()))->assertForbidden();
    }

    public function test_requires_exactly_one_service_or_direction_for_an_account(): void
    {
        $service = Service::create(['name' => 'Urologie', 'slug' => 'urologie']);
        $this->actingAs($this->admin);
        $account = ['name' => 'Compte', 'email' => 'compte@example.com', 'password' => 'motdepasse-long'];

        $this->post('/admin/users', $account)->assertSessionHasErrors('service_id');
        $this->post('/admin/users', [...$account, 'service_id' => $service->id, 'direction_id' => $this->direction->id])->assertSessionHasErrors('service_id');
        $this->post('/admin/users', [...$account, 'direction_id' => $this->direction->id])->assertSessionHasNoErrors();
    }

    public function test_seeds_directions_without_inventing_people(): void
    {
        $this->seed(DirectionSeeder::class);
        $this->seed(DirectionSeeder::class);

        $this->assertSame(6, Direction::count());
        $this->assertDatabaseCount('direction_members', 0);
        $this->get('/directions')->assertSee('Direction des moyens matériels');
    }
}
