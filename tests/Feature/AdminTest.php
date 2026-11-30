<?php

namespace Tests\Feature;

use App\Models\HomeCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@exemple.fr')->firstOrFail();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/cartes')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in(): void
    {
        $this->post('/admin/connexion', ['email' => 'admin@exemple.fr', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->post('/admin/connexion', ['email' => 'admin@exemple.fr', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_all_admin_pages_render(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin')->assertOk();
        $this->get('/admin/profil')->assertOk();

        foreach (array_keys(config('admin.resources')) as $resource) {
            $this->get("/admin/{$resource}")->assertOk();
            $this->get("/admin/{$resource}/creer")->assertOk();
            $id = config("admin.resources.{$resource}.model")::first()->id;
            $this->get("/admin/{$resource}/{$id}/modifier")->assertOk();
        }
    }

    public function test_admin_can_create_update_and_delete_a_card_with_image(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/cartes', [
            'title' => 'Carte de test',
            'url' => '/services',
            'color' => 'secondary',
            'sort_order' => 0,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertRedirect(route('admin.resource.index', 'cartes'));

        $card = HomeCard::where('title', 'Carte de test')->firstOrFail();
        $this->assertStringStartsWith('uploads/', $card->image);
        $this->assertFileExists(public_path($card->image));
        $this->get('/')->assertSee('Carte de test');

        $this->put("/admin/cartes/{$card->id}", ['title' => 'Carte modifiée', 'url' => '/', 'color' => 'primary', 'is_active' => '0'])
            ->assertRedirect();
        $this->assertSame('Carte modifiée', $card->fresh()->title);
        $this->get('/')->assertDontSee('Carte modifiée');

        $path = public_path($card->image);
        $this->delete("/admin/cartes/{$card->id}")->assertRedirect();
        $this->assertModelMissing($card);
        $this->assertFileDoesNotExist($path);
    }

    public function test_article_html_is_sanitized(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/actualites', [
            'title' => 'Actu test',
            'body' => '<p onclick="alert(1)">Bonjour <a href="javascript:alert(1)">x</a></p><script>alert(1)</script>',
        ])->assertRedirect();

        $this->get('/actualites/actu-test')
            ->assertOk()
            ->assertDontSee('onclick', false)
            ->assertDontSee('javascript:', false)
            ->assertDontSee('<script>', false);
    }

    public function test_unknown_resource_returns_404(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/inconnu')->assertNotFound();
    }

    protected function tearDown(): void
    {
        foreach (File::glob(public_path('uploads/*')) as $file) {
            File::delete($file);
        }
        parent::tearDown();
    }
}
