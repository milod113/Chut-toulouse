<?php

namespace Tests\Feature;

use App\Models\HomeCard;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\QuickLink;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_settings_saved_by_the_administrator_appear_on_the_site_in_both_languages(): void
    {
        $this->asAdmin()->put('/admin/reglages', $this->settings([
            'phone' => '+213 43 00 00 00',
            'fax' => '',
            'hero_line_1' => 'Un nouveau titre',
            'hero_line_1_ar' => 'عنوان جديد',
            'figures' => [['value' => '700', 'label' => 'lits', 'label_ar' => 'سرير'], ['value' => '', 'label' => '']],
            'social' => ['Facebook' => 'https://facebook.com/chu', 'LinkedIn' => ''],
            'logo' => UploadedFile::fake()->image('logo.png'),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.settings.edit'));

        $logo = Setting::find('logo')->value;
        Storage::disk('public')->assertExists(str_replace('storage/', '', $logo));

        $this->get('/')
            ->assertSee('Un nouveau titre')
            ->assertSee('+213 43 00 00 00')
            ->assertSee('700')
            ->assertSee('https://facebook.com/chu')
            ->assertSee($logo)
            ->assertDontSee('linkedin.com');
        $this->get('/a-propos')->assertDontSee('Fax');
        $this->withSession(['locale' => 'ar'])->get('/')->assertSee('عنوان جديد')->assertSee('سرير');
    }

    public function test_rejects_an_incomplete_figure_and_an_unsafe_social_address(): void
    {
        $this->asAdmin()->put('/admin/reglages', $this->settings([
            'figures' => [['value' => '12', 'label' => '']],
            'social' => ['Facebook' => 'javascript:alert(1)'],
        ]))->assertSessionHasErrors(['figures.0.label', 'social.Facebook']);

        $this->assertSame(0, Setting::count());
    }

    public function test_replacing_a_card_photo_drops_the_previous_credit(): void
    {
        $card = HomeCard::where('image', 'images/card-rdv.jpg')->firstOrFail();

        $this->asAdmin()->put("/admin/cards/{$card->id}", [
            'title' => 'Rendez-vous', 'link' => '/contact', 'color' => 'primary', 'sort_order' => 1, 'is_active' => '1',
            ...$card->only(HomeCard::CREDITS),
            'photo' => UploadedFile::fake()->image('photo.jpg', 1600, 1200),
        ])->assertSessionHasNoErrors();

        $card->refresh();
        $this->assertNull($card->credit_author);
        $this->assertSame('/contact', $card->url);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $card->image));
        $this->get('/')->assertSee($card->image)->assertSee('Rendez-vous');

        $this->delete("/admin/cards/{$card->id}");

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_hidden_card_and_a_removed_shortcut_leave_the_home_page(): void
    {
        $card = HomeCard::firstOrFail();
        $card->update(['title' => 'Carte à masquer']);
        $shortcut = QuickLink::firstOrFail();
        $shortcut->update(['label' => 'Raccourci à retirer']);

        $this->asAdmin()->put("/admin/cards/{$card->id}", ['title' => $card->title, 'link' => '/services', 'color' => 'primary', 'sort_order' => 1])->assertSessionHasNoErrors();
        $this->delete("/admin/quick-links/{$shortcut->id}");

        $this->get('/')->assertDontSee('Carte à masquer')->assertDontSee('Raccourci à retirer');
    }

    public function test_builds_a_menu_section_down_to_a_link_to_a_new_page(): void
    {
        $page = Page::create(['title' => 'Don du sang', 'slug' => 'don-du-sang', 'content' => 'Texte']);
        $this->asAdmin();

        $this->post('/admin/menu-items', ['location' => 'main', 'label' => 'Solidarité', 'sort_order' => 9])->assertSessionHasNoErrors();
        $section = MenuItem::where('label', 'Solidarité')->firstOrFail();
        $this->post('/admin/menu-items', ['location' => 'main', 'parent_id' => $section->id, 'label' => 'Donner', 'sort_order' => 1]);
        $column = MenuItem::where('label', 'Donner')->firstOrFail();
        $this->post('/admin/menu-items', ['location' => 'main', 'parent_id' => $column->id, 'label' => 'Donner son sang', 'label_ar' => 'تبرع بالدم', 'link' => '/pages/don-du-sang', 'sort_order' => 1])->assertSessionHasNoErrors();

        $this->get('/')->assertSeeInOrder(['Solidarité', 'Donner', 'href="/pages/don-du-sang"'], false);
        $this->withSession(['locale' => 'ar'])->get('/')->assertSee('تبرع بالدم');

        $this->delete('/admin/pages/don-du-sang');
        $this->assertDatabaseMissing('menu_items', ['url' => $page->publicPath()]);

        $this->delete("/admin/menu-items/{$section->id}");
        $this->assertDatabaseMissing('menu_items', ['id' => $column->id]);
    }

    public function test_a_link_cannot_receive_children(): void
    {
        $link = MenuItem::where('location', MenuItem::MAIN)->where('url', '/services')->firstOrFail();

        $this->asAdmin()->post('/admin/menu-items', ['location' => 'main', 'parent_id' => $link->id, 'label' => 'Trop profond', 'link' => '/contact', 'sort_order' => 1])->assertNotFound();
    }

    #[TestWith(['javascript:alert(1)'])]
    #[TestWith(['//exemple.dz'])]
    #[TestWith([''])]
    public function test_rejects_an_unsafe_or_missing_link_address(string $address): void
    {
        $this->asAdmin()->post('/admin/menu-items', ['location' => 'top', 'label' => 'Lien', 'custom_url' => $address, 'sort_order' => 1])
            ->assertSessionHasErrors('custom_url');
    }

    public function test_the_about_page_text_is_edited_in_pages(): void
    {
        $this->asAdmin()->put('/admin/pages/a-propos', ['title' => 'Notre hôpital', 'content' => 'Texte de présentation saisi', 'is_validated' => '1'])->assertSessionHasNoErrors();

        $this->get('/a-propos')->assertSee('Notre hôpital')->assertSee('Texte de présentation saisi');
    }

    public function test_every_site_screen_opens_for_the_administrator(): void
    {
        $this->asAdmin();
        $column = MenuItem::roots(MenuItem::MAIN)->firstOrFail()->children()->firstOrFail();

        foreach ([
            '/admin/reglages', '/admin/cards', '/admin/cards/create', '/admin/cards/'.HomeCard::value('id').'/edit',
            '/admin/quick-links/create', '/admin/quick-links/'.QuickLink::value('id').'/edit',
            '/admin/menu-items', '/admin/menu-items/create', "/admin/menu-items/create?parent={$column->id}", '/admin/menu-items/create?location=top',
            "/admin/menu-items/{$column->id}/edit", '/admin/menu-items/'.$column->children()->value('id').'/edit',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_a_service_chief_cannot_change_the_site(): void
    {
        $chief = User::factory()->create();
        $chief->forceFill(['service_id' => Service::value('id')])->save();

        $this->actingAs($chief);

        $this->get('/admin/reglages')->assertForbidden();
        $this->put('/admin/reglages', $this->settings())->assertForbidden();
        $this->get('/admin/menu-items')->assertForbidden();
        $this->delete('/admin/cards/'.HomeCard::value('id'))->assertForbidden();
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function settings(array $changes = []): array
    {
        return [
            'name' => 'CHU de Tlemcen', 'short_name' => 'TLEMCEN', 'baseline' => 'Centre hospitalo-universitaire',
            'address' => 'Tlemcen', 'hero_line_1' => 'Titre', 'hero_line_2' => 'Suite',
            'phone' => '+213 43 41 72 34', 'email' => 'chut@chu-tlemcen.dz', ...$changes,
        ];
    }
}
