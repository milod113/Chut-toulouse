<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function payload(): array
    {
        return [
            'type' => 'Réclamation', 'name' => 'Personne Essai', 'phone' => '+213 550 00 00 00',
            'subject' => 'Attente', 'message' => 'Message d’essai suffisamment long.', 'consent' => '1',
        ];
    }

    public function test_stores_a_message_encrypted_and_gives_a_reference(): void
    {
        $this->post('/contact', [...$this->payload(), 'status' => 'Traité', 'note' => 'Intrus'])->assertSessionHasNoErrors();

        $message = ContactMessage::sole();
        $this->assertSame(['Nouveau', null, 'Personne Essai'], [$message->status, $message->note, $message->name]);
        $this->assertStringNotContainsString('Personne', DB::table('contact_messages')->value('name'));
        $this->get('/contact')->assertSee($message->reference);
    }

    #[TestWith(['consent', ['consent' => '']])]
    #[TestWith(['email', ['phone' => '']])]
    #[TestWith(['phone', ['phone' => 'abc']])]
    #[TestWith(['type', ['type' => 'Autre']])]
    #[TestWith(['message', ['message' => 'court']])]
    public function test_rejects_an_incomplete_or_invalid_message(string $field, array $change): void
    {
        $this->post('/contact', [...$this->payload(), ...$change])->assertSessionHasErrors($field);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_shows_errors_in_arabic_on_the_arabic_site(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->post('/contact', [...$this->payload(), 'name' => ''])
            ->assertSessionHasErrors(['name' => 'هذا الحقل إجباري.']);
    }

    public function test_discards_a_message_that_fills_the_hidden_field(): void
    {
        $this->post('/contact', [...$this->payload(), 'website' => 'spam'])->assertRedirect(route('contact'));

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_limits_repeated_sending(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/contact', $this->payload());
        }

        $this->post('/contact', $this->payload())->assertTooManyRequests();
    }

    public function test_keeps_messages_away_from_guests_and_service_chiefs(): void
    {
        $message = ContactMessage::create([...$this->payload(), 'locale' => 'fr']);
        $chief = User::factory()->chiefOf(Service::create(['name' => 'Urologie', 'slug' => 'urologie']))->create();

        $this->get("/admin/messages/{$message->id}")->assertRedirect(route('admin.login'));
        $this->actingAs($chief)->get('/admin/messages')->assertForbidden();
        $this->get("/admin/messages/{$message->id}")->assertForbidden();
    }

    public function test_administrator_follows_up_and_deletes_a_message(): void
    {
        $message = ContactMessage::create([...$this->payload(), 'message' => '<script>alert(1)</script> texte', 'locale' => 'fr']);
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/messages?statut=Nouveau')->assertSee($message->reference);
        $this->get("/admin/messages/{$message->id}")->assertDontSee('<script>alert(1)</script>', false);
        $this->put("/admin/messages/{$message->id}", ['status' => 'Traité', 'note' => 'Rappelé'])->assertSessionHasNoErrors();
        $this->assertSame(['Traité', 'Rappelé'], [$message->fresh()->status, $message->fresh()->note]);

        $this->delete("/admin/messages/{$message->id}");
        $this->assertModelMissing($message);
    }
}
