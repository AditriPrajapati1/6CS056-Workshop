<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SecurityAndCrudFeatureTest extends TestCase
{
    use DatabaseMigrations;

    public function test_normal_user_cannot_view_admin_user_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    public function test_registration_always_assigns_normal_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Normal User',
            'email' => 'normal@example.com',
            'phone' => '1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'email' => 'normal@example.com',
            'role' => 'user',
        ]);
    }

    public function test_course_owner_is_set_from_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Laravel Basics',
            'description' => 'Beginner course',
            'duration_weeks' => 8,
            'fee' => 99.50,
            'difficulty' => 'easy',
            'is_active' => true,
            'user_id' => 999,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Basics',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_show_edit_update_or_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = $owner->courses()->create([
            'name' => 'Owner Course',
            'description' => null,
            'duration_weeks' => 4,
            'fee' => 50,
            'difficulty' => 'medium',
            'is_active' => true,
        ]);

        $this->actingAs($other);

        $this->get(URL::signedRoute('courses.show', ['course' => $course]))->assertForbidden();
        $this->get(URL::signedRoute('courses.edit', ['course' => $course]))->assertForbidden();
        $this->put(URL::signedRoute('courses.update', ['course' => $course]), [
            'name' => 'Changed',
            'description' => null,
            'duration_weeks' => 4,
            'fee' => 50,
            'difficulty' => 'medium',
            'is_active' => true,
        ])->assertForbidden();
        $this->delete(URL::signedRoute('courses.destroy', ['course' => $course]))->assertForbidden();
    }

    public function test_student_update_accepts_its_own_email_but_rejects_duplicate(): void
    {
        $user = User::factory()->create();
        $student = $user->students()->create([
            'name' => 'Alex Smith',
            'email' => 'alex@example.com',
            'phone' => '1234567890',
            'address' => 'Main Street',
            'date_of_birth' => '2000-01-01',
        ]);
        Student::create([
            'name' => 'Other Student',
            'email' => 'other@example.com',
            'phone' => '0987654321',
        ]);

        $this->actingAs($user)->put(URL::signedRoute('students.update', ['student' => $student]), [
            'name' => 'Alex Smith',
            'email' => 'alex@example.com',
            'phone' => '1234567890',
            'address' => 'Main Street',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect();

        $this->put(URL::signedRoute('students.update', ['student' => $student]), [
            'name' => 'Alex Smith',
            'email' => 'other@example.com',
            'phone' => '1234567890',
            'address' => 'Main Street',
            'date_of_birth' => '2000-01-01',
        ])->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_sees_all_students_in_shared_directory(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owner->students()->create([
            'name' => 'First Student',
            'email' => 'first@example.com',
            'phone' => '1234567890',
        ]);
        $other->students()->create([
            'name' => 'Second Student',
            'email' => 'second@example.com',
            'phone' => '0987654321',
        ]);

        $this->actingAs($owner)
            ->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonFragment(['email' => 'first@example.com'])
            ->assertJsonFragment(['email' => 'second@example.com']);
    }

    public function test_every_user_can_view_edit_update_and_delete_shared_students(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $student = $owner->students()->create([
            'name' => 'Private Student',
            'email' => 'private@example.com',
            'phone' => '1234567890',
        ]);

        $this->actingAs($other);

        $this->get(URL::signedRoute('students.show', ['student' => $student]))->assertOk();
        $this->get(URL::signedRoute('students.edit', ['student' => $student]))->assertOk();
        $this->put(URL::signedRoute('students.update', ['student' => $student]), [
            'name' => 'Changed Student',
            'email' => 'private@example.com',
            'phone' => '0987654321',
        ])->assertRedirect();
        $this->delete(URL::signedRoute('students.destroy', ['student' => $student]))->assertRedirect();
    }

    public function test_admin_owned_student_is_view_only_to_others_and_not_deleteable_by_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $other = User::factory()->create();
        $student = $admin->students()->create([
            'name' => 'Admin Student',
            'email' => 'admin.student@example.com',
            'phone' => '1234567890',
        ]);

        $this->actingAs($admin)
            ->get(URL::signedRoute('students.edit', ['student' => $student]))
            ->assertOk();
        $this->actingAs($admin)
            ->delete(URL::signedRoute('students.destroy', ['student' => $student]))
            ->assertForbidden();

        $this->actingAs($other)
            ->get(URL::signedRoute('students.edit', ['student' => $student]))
            ->assertForbidden();
        $this->actingAs($other)
            ->delete(URL::signedRoute('students.destroy', ['student' => $student]))
            ->assertForbidden();
    }

    public function test_student_validation_rejects_numbers_future_birth_and_invalid_phone(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('students.store'), [
            'name' => 'Alex123',
            'email' => 'invalid',
            'phone' => 'abc',
            'address' => str_repeat('a', 501),
            'date_of_birth' => now()->addDay()->toDateString(),
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'address', 'date_of_birth']);
    }

    public function test_student_data_rejects_invalid_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson(route('students.data', ['page' => 0]))
            ->assertUnprocessable();
        $this->actingAs($user)->getJson(route('students.data', ['page' => 'abc']))
            ->assertUnprocessable();
        $this->actingAs($user)->getJson(route('students.data', ['search' => str_repeat('a', 101)]))
            ->assertUnprocessable();
    }

    public function test_course_search_is_paginated_and_rejects_invalid_pages(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 11; $index++) {
            $user->courses()->create([
                'name' => "Course {$index}",
                'description' => null,
                'duration_weeks' => 4,
                'fee' => 50,
                'difficulty' => 'easy',
                'is_active' => true,
            ]);
        }

        $this->actingAs($user)
            ->getJson(route('courses.search', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'courses')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->actingAs($user)
            ->getJson(route('courses.search', ['page' => 0]))
            ->assertUnprocessable();
    }

    public function test_course_api_prevents_normal_user_from_another_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = $owner->courses()->create([
            'name' => 'Private Course',
            'description' => null,
            'duration_weeks' => 4,
            'fee' => 50,
            'difficulty' => 'medium',
            'is_active' => true,
        ]);

        $this->actingAs($other)
            ->getJson("/api/courses/{$course->id}")
            ->assertForbidden();
        $this->actingAs($other)
            ->deleteJson("/api/courses/{$course->id}")
            ->assertForbidden();
    }

    public function test_student_links_cannot_be_changed_to_another_student(): void
    {
        $user = User::factory()->create();
        $first = $user->students()->create([
            'name' => 'First Student',
            'email' => 'first@example.com',
            'phone' => '1234567890',
        ]);
        $second = $user->students()->create([
            'name' => 'Second Student',
            'email' => 'second@example.com',
            'phone' => '0987654321',
        ]);

        $editUrl = URL::signedRoute('students.edit', ['student' => $first]);
        $this->actingAs($user)->get($editUrl)->assertOk();

        $tamperedEditUrl = str_replace(
            "/students/{$first->id}/edit",
            "/students/{$second->id}/edit",
            $editUrl
        );
        $this->actingAs($user)->get($tamperedEditUrl)->assertForbidden();

        $updateUrl = URL::signedRoute('students.update', ['student' => $first]);
        $tamperedUpdateUrl = str_replace(
            "/students/{$first->id}",
            "/students/{$second->id}",
            $updateUrl
        );
        $this->actingAs($user)->put($tamperedUpdateUrl, [
            'name' => 'Changed Student',
            'email' => 'second@example.com',
            'phone' => '0987654321',
        ])->assertForbidden();
    }

    public function test_student_directory_returns_signed_action_urls(): void
    {
        $user = User::factory()->create();
        $student = $user->students()->create([
            'name' => 'Alex Smith',
            'email' => 'alex@example.com',
            'phone' => '1234567890',
        ]);

        $this->actingAs($user)
            ->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonPath('students.0.email', 'alex@example.com')
            ->assertJsonPath('students.0.show_url', URL::signedRoute('students.show', ['student' => $student]))
            ->assertJsonPath('students.0.edit_url', URL::signedRoute('students.edit', ['student' => $student]))
            ->assertJsonPath('students.0.delete_url', URL::signedRoute('students.destroy', ['student' => $student]));
    }

    public function test_course_links_cannot_be_changed_to_another_course(): void
    {
        $user = User::factory()->create();
        $first = $user->courses()->create([
            'name' => 'First Course',
            'description' => null,
            'duration_weeks' => 4,
            'fee' => 50,
            'difficulty' => 'easy',
            'is_active' => true,
        ]);
        $second = $user->courses()->create([
            'name' => 'Second Course',
            'description' => null,
            'duration_weeks' => 6,
            'fee' => 75,
            'difficulty' => 'medium',
            'is_active' => true,
        ]);

        $editUrl = URL::signedRoute('courses.edit', ['course' => $first]);
        $this->actingAs($user)->get($editUrl)->assertOk();

        $tamperedEditUrl = str_replace(
            "/courses/{$first->id}/edit",
            "/courses/{$second->id}/edit",
            $editUrl
        );
        $this->actingAs($user)->get($tamperedEditUrl)->assertForbidden();

        $updateUrl = URL::signedRoute('courses.update', ['course' => $first]);
        $tamperedUpdateUrl = str_replace(
            "/courses/{$first->id}",
            "/courses/{$second->id}",
            $updateUrl
        );
        $this->actingAs($user)->put($tamperedUpdateUrl, [
            'name' => 'Changed Course',
            'description' => null,
            'duration_weeks' => 4,
            'fee' => 50,
            'difficulty' => 'easy',
            'is_active' => true,
        ])->assertForbidden();
    }

    public function test_course_search_returns_signed_action_urls(): void
    {
        $user = User::factory()->create();
        $course = $user->courses()->create([
            'name' => 'Laravel Basics',
            'description' => null,
            'duration_weeks' => 8,
            'fee' => 99.50,
            'difficulty' => 'easy',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->getJson(route('courses.search'))
            ->assertOk()
            ->assertJsonPath('courses.0.name', 'Laravel Basics')
            ->assertJsonPath('courses.0.show_url', URL::signedRoute('courses.show', ['course' => $course]))
            ->assertJsonPath('courses.0.edit_url', URL::signedRoute('courses.edit', ['course' => $course]))
            ->assertJsonPath('courses.0.delete_url', URL::signedRoute('courses.destroy', ['course' => $course]));
    }

    public function test_admin_navbar_does_not_link_to_the_users_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee(route('admin.users.index'));
    }
}
