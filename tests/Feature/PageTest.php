<?php

namespace Tests\Feature;

use App\Models\HomeCard;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\QuickLink;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PageSeeder::class);
    }

    #[TestWith(['urgences'])]
    #[TestWith(['visites-et-horaires'])]
    #[TestWith(['preparer-mon-hospitalisation'])]
    #[TestWith(['prendre-rendez-vous'])]
    #[TestWith(['mentions-legales'])]
    #[TestWith(['donnees-personnelles'])]
    public function test_renders_a_seeded_page_marked_as_awaiting_validation(string $slug): void
    {
        $this->get("/pages/{$slug}")->assertOk()->assertSee('en cours de validation');
    }

    public function test_every_menu_and_shortcut_link_leads_to_a_built_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        $urls = MenuItem::whereNotNull('url')->pluck('url')
            ->merge(HomeCard::pluck('url'))
            ->merge(QuickLink::pluck('url'))
            ->map(fn (string $url): string => strtok($url, '#'))
            ->unique()
            ->reject(fn (string $url): bool => $url === '/admin');

        foreach ($urls as $url) {
            $this->assertNotSame('/en-construction', $url);
            $this->get($url)->assertOk();
        }
    }

    public function test_lists_every_page_in_the_sitemap(): void
    {
        $response = $this->get('/plan-du-site')->assertOk();

        foreach (Page::all() as $page) {
            $response->assertSee($page->publicPath());
        }
    }

    public function test_credits_every_photo_used_on_the_home_cards(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/credits-photos')->assertOk();

        $this->assertSame(HomeCard::count(), HomeCard::whereNotNull('credit_author')->count());

        foreach (HomeCard::all() as $card) {
            $response->assertSee($card->credit_author)->assertSee($card->credit_source);
        }
    }

    public function test_offers_the_emergency_numbers_as_call_links(): void
    {
        $this->get('/pages/urgences')
            ->assertSee('href="tel:14"', false)
            ->assertSee('href="tel:+21343417234"', false);
    }

    public function test_administrator_edits_and_validates_a_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put('/admin/pages/urgences', [
                'title' => 'Urgences',
                'phones' => "Secours | 14\r\nStandard | +213 43 41 72 34",
                'content' => '## Nouveau texte <script>alert(1)</script>',
                'is_validated' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.pages.index'));

        $this->get('/pages/urgences')
            ->assertSee('Nouveau texte')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('en cours de validation');
    }

    public function test_rejects_a_call_number_written_in_the_wrong_format(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put('/admin/pages/urgences', ['title' => 'Urgences', 'content' => 'Texte', 'phones' => 'Secours 14'])
            ->assertSessionHasErrors('phones');
    }

    public function test_forbids_deleting_a_page_linked_from_the_site(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->delete('/admin/pages/urgences')
            ->assertForbidden();

        $this->assertDatabaseHas('pages', ['slug' => 'urgences']);
    }

    public function test_seeding_again_keeps_an_edited_page(): void
    {
        Page::where('slug', 'urgences')->firstOrFail()->update(['content' => 'Texte saisi']);

        $this->seed(PageSeeder::class);

        $this->assertSame('Texte saisi', Page::where('slug', 'urgences')->value('content'));
    }
}
