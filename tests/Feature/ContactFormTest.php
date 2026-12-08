<?php

namespace Tests\Feature;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Rina',
            'contact' => 'rina@example.com',
            'subject' => 'Proyek',
            'body' => 'Halo, saya ingin berdiskusi tentang proyek.',
        ];
    }

    public function test_visitor_can_send_a_message(): void
    {
        $this->post(route('contact.store'), $this->validPayload())
            ->assertRedirect(route('home').'#kontak')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('messages', ['name' => 'Rina', 'is_read' => false]);
    }

    public function test_honeypot_submission_is_silently_discarded(): void
    {
        $this->post(route('contact.store'), [...$this->validPayload(), 'website' => 'http://spam.test'])
            ->assertSessionHas('success');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_message_requires_name_contact_and_body(): void
    {
        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'contact', 'body']);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        foreach (range(1, 3) as $attempt) {
            $this->post(route('contact.store'), $this->validPayload());
        }

        $this->from(route('home'))
            ->post(route('contact.store'), $this->validPayload())
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('body');

        $this->assertSame(3, Message::query()->count());
    }
}
