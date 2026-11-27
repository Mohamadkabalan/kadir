<?php

namespace Tests\Feature;

use Tests\Concerns\MigratesAppTables;
use Tests\TestCase;

class FormPersistenceTest extends TestCase
{
    use MigratesAppTables;

    public function test_valid_contact_message_is_stored()
    {
        $payload = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone_number' => '044 000 00 00',
            'msg_subject' => 'Termin',
            'message' => 'Ich hätte gerne einen Termin.',
        ];

        $this->postJson('/contact/create', $payload)
            ->assertOk()
            ->assertJson(['status' => 200]);

        $this->assertDatabaseHas('contacts', $payload);
    }

    public function test_valid_newsletter_signup_is_stored()
    {
        $this->postJson('/newsletter/create', ['email' => 'jane@example.com'])
            ->assertOk()
            ->assertJson(['status' => 200]);

        $this->assertDatabaseHas('newsletters', ['email' => 'jane@example.com']);
    }
}
