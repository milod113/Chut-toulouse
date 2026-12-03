<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\Establishment;
use App\Models\MapPoint;
use App\Models\Photo;
use App\Models\QuickLink;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoAndAccessTest extends TestCase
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

    public function test_administrator_adds_a_service_banner_and_gallery(): void
    {
        $this->asAdmin()->put("/admin/services/{$this->service->slug}", [
            'name' => $this->service->name,
            'banner' => UploadedFile::fake()->image('banniere.jpg', 2400, 900),
        ])->assertSessionHasNoErrors();

        $this->post("/admin/services/{$this->service->slug}/photos", [
            'album' => 'Le service',
            'caption' => 'Salle de consultation',
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertSessionHasNoErrors();

        $banner = $this->service->fresh()->banner;
        Storage::disk('public')->assertExists($banner);
        $this->assertSame(2, $this->service->photos()->count());

        $this->get("/services/{$this->service->slug}")
            ->assertSee($banner)
            ->assertSee('Galerie photos')
            ->assertSee('Salle de consultation');
    }

    public function test_a_chief_banner_and_photos_wait_for_approval(): void
    {
        $chief = User::factory()->create();
        $chief->forceFill(['service_id' => $this->service->id])->save();

        $this->actingAs($chief)->put("/admin/services/{$this->service->slug}", [
            'banner' => UploadedFile::fake()->image('banniere.jpg', 1200, 500),
        ])->assertSessionHasNoErrors();
        $this->post("/admin/services/{$this->service->slug}/photos", [
            'album' => 'Équipe',
            'images' => [UploadedFile::fake()->image('a.jpg')],
        ])->assertSessionHasNoErrors();

        $this->assertNull($this->service->fresh()->banner);
        $this->assertSame(0, $this->service->photos()->count());
        $this->assertSame([], Storage::disk('public')->allFiles());

        ChangeRequest::pending()->get()->each->approve();

        Storage::disk('public')->assertExists($this->service->fresh()->banner);
        $this->assertSame(1, $this->service->photos()->count());
    }

    public function test_deleting_a_service_removes_its_photos_and_banner(): void
    {
        $this->asAdmin()->put("/admin/services/{$this->service->slug}", ['name' => $this->service->name, 'banner' => UploadedFile::fake()->image('b.jpg')]);
        $this->post("/admin/services/{$this->service->slug}/photos", ['album' => 'Album', 'images' => [UploadedFile::fake()->image('a.jpg')]]);

        $this->delete("/admin/services/{$this->service->slug}");

        $this->assertSame(0, Photo::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_administrator_manages_an_establishment_banner_and_gallery(): void
    {
        $establishment = Establishment::firstOrFail();
        $this->asAdmin();

        $this->put("/admin/establishments/{$establishment->slug}", [
            'name' => $establishment->name,
            'banner' => UploadedFile::fake()->image('vue.jpg', 2000, 800),
            'photos' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertSessionHasNoErrors();

        $this->assertSame(2, $establishment->photos()->count());
        $this->get("/etablissements/{$establishment->slug}")->assertSee($establishment->fresh()->banner)->assertSee('Galerie photos');

        $this->put("/admin/establishments/{$establishment->slug}", [
            'name' => $establishment->name,
            'remove_banner' => '1',
            'remove_photos' => [$establishment->photos()->value('id')],
        ])->assertSessionHasNoErrors();

        $this->assertNull($establishment->fresh()->banner);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_the_access_page_shows_the_plan_with_numbered_points_in_legend_order(): void
    {
        $this->asAdmin()->put('/admin/map-points/plan', [
            'plan' => UploadedFile::fake()->image('plan.png', 1600, 1000),
            'map_latitude' => '34.88',
            'map_longitude' => '-1.31',
        ])->assertSessionHasNoErrors();

        $this->post('/admin/map-points', ['kind' => 'parking', 'name' => 'Parking visiteurs', 'x' => 80, 'y' => 70, 'sort_order' => 1])->assertSessionHasNoErrors();
        $this->post('/admin/map-points', ['kind' => 'emergency', 'name' => 'Urgences médicales', 'name_ar' => 'الاستعجالات الطبية', 'x' => 10.5, 'y' => 20, 'sort_order' => 1])->assertSessionHasNoErrors();
        $this->post('/admin/map-points', ['kind' => 'building', 'name' => 'Pavillon A', 'sort_order' => 1])->assertSessionHasNoErrors();

        $this->assertSame(['Urgences médicales', 'Pavillon A', 'Parking visiteurs'], MapPoint::numbered()->pluck('name')->all());

        $this->get('/plan-d-acces')
            ->assertOk()
            ->assertSee(Setting::find('site_plan')->value)
            ->assertSee('left: 10.5%; top: 20%', false)
            ->assertSeeInOrder(['Urgences médicales', 'Pavillon A', 'Parking visiteurs'])
            ->assertSee('marker=34.88%2C-1.31', false);
        $this->withSession(['locale' => 'ar'])->get('/plan-d-acces')->assertOk()->assertSee('الاستعجالات الطبية');
    }

    public function test_the_access_page_works_without_a_plan(): void
    {
        $this->get('/plan-d-acces')->assertOk()->assertSee('sera publié prochainement')->assertSee('google.com/maps/dir');
    }

    public function test_rejects_a_point_placed_on_one_axis_only_or_outside_the_plan(): void
    {
        $this->asAdmin()->post('/admin/map-points', ['kind' => 'entrance', 'name' => 'Entrée', 'x' => 50, 'sort_order' => 1])->assertSessionHasErrors('y');
        $this->post('/admin/map-points', ['kind' => 'entrance', 'name' => 'Entrée', 'x' => 120, 'y' => 5, 'sort_order' => 1])->assertSessionHasErrors('x');
        $this->post('/admin/map-points', ['kind' => 'helipad', 'name' => 'Entrée', 'sort_order' => 1])->assertSessionHasErrors('kind');
    }

    public function test_the_shortcut_and_menu_lead_to_the_access_page(): void
    {
        $this->assertSame('/plan-d-acces', QuickLink::where('label', 'Plans et accès')->value('url'));
        $this->get('/')->assertSee('href="/plan-d-acces"', false);
    }

    public function test_admin_screens_open_and_stay_closed_to_a_service_chief(): void
    {
        $point = MapPoint::create(['kind' => 'building', 'name' => 'Pavillon B']);
        $this->asAdmin();

        foreach (['/admin/map-points', '/admin/map-points/create', "/admin/map-points/{$point->id}/edit", "/admin/services/{$this->service->slug}/photos", "/admin/services/{$this->service->slug}/photos/create"] as $url) {
            $this->get($url)->assertOk();
        }

        $chief = User::factory()->create();
        $chief->forceFill(['service_id' => $this->service->id])->save();
        $this->actingAs($chief)->get('/admin/map-points')->assertForbidden();
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }
}
