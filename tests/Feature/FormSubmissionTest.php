<?php

namespace Tests\Feature;

use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    public function test_contact_form_requires_all_fields()
    {
        $this->postJson('/contact/create', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone_number', 'msg_subject', 'message']);
    }

    public function test_contact_form_rejects_an_invalid_email()
    {
        $this->postJson('/contact/create', [
            'name' => 'Jane',
            'email' => 'not-an-email',
            'phone_number' => '044 000 00 00',
            'msg_subject' => 'Termin',
            'message' => 'Hallo',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_newsletter_requires_a_valid_email()
    {
        $this->postJson('/newsletter/create', ['email' => 'nope'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_form_routes_have_distinct_names()
    {
        $this->assertSame(url('/contact/create'), route('contact.store'));
        $this->assertSame(url('/newsletter/create'), route('newsletter.store'));
    }
}
