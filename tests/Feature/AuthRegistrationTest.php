<?php

namespace Tests\Feature;

use App\Models\User;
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
            'phone' => '1234567890',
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
            'phone' => '1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_requires_a_valid_phone_number(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Phone User',
            'email' => 'phone@example.com',
            'phone' => 'invalid',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_registration_accepts_a_name_with_letters_and_common_separators(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => "Élodie O'Neil-Smith",
            'email' => 'elodie@example.com',
            'phone' => '1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('users', [
            'name' => "Élodie O'Neil-Smith",
            'email' => 'elodie@example.com',
        ]);
        $this->assertDatabaseHas('students', [
            'name' => "Élodie O'Neil-Smith",
            'email' => 'elodie@example.com',
            'phone' => '1234567890',
        ]);
    }

    public function test_login_creates_a_student_record_for_an_existing_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'password' => 'password123',
        ]);
        $student = $user->students()->create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'phone' => '1234567890',
        ]);

        $this->post(route('login.authenticate'), [
            'email' => $user->email,
            'password' => 'password123',
        ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'existing@example.com',
            'phone' => '1234567890',
        ]);
    }
}
