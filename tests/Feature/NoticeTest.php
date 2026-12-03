<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\Direction;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class NoticeTest extends TestCase
{
    use RefreshDatabase;

    private Direction $direction;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        $this->travelTo('2026-12-03 09:00:00 UTC');
        $this->direction = Direction::create(['name' => 'Moyens', 'slug' => 'moyens']);
    }

    #[TestWith(['tenders', '/appels-d-offres', ['title' => 'Avis essai', 'deadline' => '2026-12-20']])]
    #[TestWith(['competitions', '/concours', ['title' => 'Avis essai', 'deadline' => '2026-12-20', 'positions' => 3]])]
    #[TestWith(['trainings', '/formations', ['title' => 'Avis essai', 'starts_on' => '2026-12-20']])]
    #[TestWith(['events', '/agenda', ['title' => 'Avis essai', 'starts_on' => '2026-12-20']])]
    public function test_publishes_a_notice_on_its_page_and_on_the_direction(string $section, string $url, array $data): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post("/admin/directions/moyens/{$section}", [...$data, 'file' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();

        $notice = $this->direction->{$section}()->sole();
        Storage::disk('public')->assertExists($notice->file);
        $this->get($url)->assertSee('Avis essai');
        $this->get('/directions/moyens')->assertSee('Avis essai');
        $this->withSession(['locale' => 'ar'])->get($url)->assertSee('dir="rtl"', false);
        $this->get("/admin/directions/moyens/{$section}")->assertSee('Avis essai');
        $this->get("/admin/directions/moyens/{$section}/{$notice->id}/edit")->assertOk();
    }

    public function test_keeps_each_kind_of_notice_in_its_own_list(): void
    {
        $tender = $this->direction->tenders()->create(['title' => 'Marché', 'deadline' => '2026-12-20']);

        $this->get('/concours')->assertDontSee('Marché');
        $this->actingAs(User::factory()->admin()->create())
            ->get("/admin/directions/moyens/competitions/{$tender->id}/edit")
            ->assertNotFound();
    }

    #[TestWith(['2026-12-04', null, null, 'Ouvert'])]
    #[TestWith(['2026-12-03', null, null, 'Ouvert'])]
    #[TestWith(['2026-12-03', '09:30', null, 'Clos'])]
    #[TestWith(['2026-12-03', '10:30', null, 'Ouvert'])]
    #[TestWith(['2026-12-02', null, null, 'Clos'])]
    #[TestWith(['2026-12-20', null, 'Annulé', 'Annulé'])]
    public function test_states_whether_a_tender_is_still_open_in_algerian_time(string $deadline, ?string $time, ?string $outcome, string $expected): void
    {
        $notice = $this->direction->tenders()->create(['title' => 'M', 'deadline' => $deadline, 'deadline_time' => $time, 'outcome' => $outcome]);

        $this->assertSame($expected, $notice->state());
    }

    public function test_requires_a_deadline_for_a_tender(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/directions/moyens/tenders', ['title' => 'M'])
            ->assertSessionHasErrors('deadline');
    }

    public function test_waits_for_approval_when_a_direction_publishes_a_notice(): void
    {
        $this->actingAs(User::factory()->managerOf($this->direction)->create())
            ->post('/admin/directions/moyens/tenders', ['title' => 'En attente', 'deadline' => '2026-12-20'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('notices', 0);

        ChangeRequest::sole()->approve();

        $this->assertSame('tender', Notice::sole()->kind);
        $this->get('/appels-d-offres')->assertSee('En attente');
    }
}
