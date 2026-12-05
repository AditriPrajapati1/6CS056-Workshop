<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejects_names_with_digits_or_symbols(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jane123!',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_an_invalid_email_address(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jane Doe',
            'email' => 'not-an-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_accepts_a_name_with_letters_and_common_separators(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => "Élodie O'Neil-Smith",
            'email' => 'elodie@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('users', [
            'name' => "Élodie O'Neil-Smith",
            'email' => 'elodie@example.com',
        ]);
    }
}
