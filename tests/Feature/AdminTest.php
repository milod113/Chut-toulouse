<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Establishment;
use App\Models\Practitioner;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirects_a_guest_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->post('/admin/articles')->assertRedirect(route('admin.login'));
    }

    public function test_forbids_a_user_who_is_not_an_administrator(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_signs_in_an_administrator(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/admin/connexion', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_rejects_the_credentials_of_a_regular_user(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/connexion', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Identifiants incorrects.']);

        $this->assertGuest();
    }

    public function test_renders_every_admin_page(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->admin()->create());

        $records = [
            'articles' => Article::create(['title' => 'Titre', 'slug' => 'titre', 'body' => '<p>Texte</p>']),
            'services' => Service::firstOrFail(),
            'practitioners' => Practitioner::create(['first_name' => 'A', 'last_name' => 'B']),
            'establishments' => Establishment::firstOrFail(),
        ];

        $this->get('/admin')->assertOk();

        foreach ($records as $resource => $record) {
            $this->get(route("admin.{$resource}.index"))->assertOk();
            $this->get(route("admin.{$resource}.create"))->assertOk();
            $this->get(route("admin.{$resource}.edit", $record))->assertOk();
        }
    }

    public function test_creates_an_article_with_its_text_escaped(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/articles', [
                'title' => 'Journée de dépistage',
                'content' => "Premier <script>alert(1)</script>\r\n\r\nSecond",
                'image' => 'images/news-1.svg',
                'published_at' => '2026-12-01',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $this->assertSame(
            '<p>Premier &lt;script&gt;alert(1)&lt;/script&gt;</p><p>Second</p>',
            Article::where('slug', 'journee-de-depistage')->firstOrFail()->body,
        );
    }

    public function test_creates_updates_and_deletes_a_service(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->post('/admin/services', ['name' => 'Urologie']);
        $service = Service::where('slug', 'urologie')->firstOrFail();

        $this->put(route('admin.services.update', $service), ['name' => 'Urologie adulte']);
        $this->assertSame('Urologie adulte', $service->fresh()->name);

        $this->delete(route('admin.services.destroy', $service));
        $this->assertModelMissing($service);
    }

    public function test_seeding_again_keeps_the_content_entered_by_an_administrator(): void
    {
        $this->seed();
        $service = Service::firstOrFail();
        $service->update(['description' => 'Texte saisi']);
        $practitioner = Practitioner::create(['first_name' => 'A', 'last_name' => 'B']);

        $this->seed();

        $this->assertSame('Texte saisi', $service->fresh()->description);
        $this->assertModelExists($practitioner);
    }

    public function test_command_creates_an_administrator_with_a_generated_password(): void
    {
        Artisan::call('app:create-admin', ['email' => 'chef@example.com', '--no-interaction' => true]);

        preg_match('/Mot de passe : (\S+)/', Artisan::output(), $matches);
        $admin = User::where('email', 'chef@example.com')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check($matches[1], $admin->password));
    }
}
