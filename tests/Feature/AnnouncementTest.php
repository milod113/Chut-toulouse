<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_shows_current_announcements_with_the_most_urgent_first(): void
    {
        Announcement::create(['message' => 'Message simple', 'level' => 'Information']);
        Announcement::create(['message' => 'Message grave', 'message_ar' => 'رسالة عاجلة', 'level' => 'Urgent']);

        $this->get('/')->assertSeeInOrder(['Message grave', 'Message simple']);
        $this->withSession(['locale' => 'ar'])->get('/')->assertSee('رسالة عاجلة')->assertSee('عاجل');
    }

    #[TestWith([['is_active' => false]])]
    #[TestWith([['starts_on' => '2100-01-01']])]
    #[TestWith([['ends_on' => '2000-01-01']])]
    public function test_hides_an_announcement_that_is_inactive_or_outside_its_period(array $state): void
    {
        Announcement::create(['message' => 'Message caché', 'level' => 'Important', ...$state]);

        $this->get('/')->assertOk()->assertDontSee('Message caché');
    }

    public function test_includes_the_first_and_last_day_of_the_period(): void
    {
        $this->travelTo('2026-12-03 23:30:00 UTC');
        Announcement::create(['message' => 'Dès le quatre', 'level' => 'Information', 'starts_on' => '2026-12-04', 'ends_on' => '2026-12-04']);

        $this->get('/')->assertSee('Dès le quatre');
    }

    #[TestWith(['javascript:alert(1)'])]
    #[TestWith(['//autre-site.example'])]
    public function test_rejects_an_unsafe_link(string $url): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/announcements', ['message' => 'M', 'level' => 'Information', 'url' => $url])
            ->assertSessionHasErrors('url');
    }

    public function test_lets_only_an_administrator_publish_an_announcement(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/announcements')->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/announcements', ['message' => 'Collecte de sang', 'level' => 'Important', 'url' => '/pages/urgences', 'is_active' => '1'])
            ->assertSessionHasNoErrors();
        $this->get('/admin/announcements')->assertSee('Collecte de sang')->assertSee('Affichée');
    }
}
