<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_register_with_a_user_role_and_hashed_password(): void
    {
        $this->post(route('register.store'), [
            'name' => 'New User',
            'email' => 'new@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('students.index'));

        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNotSame('password123', $user->password);
    }

    public function test_invalid_login_is_rejected_and_valid_login_regenerates_session(): void
    {
        $user = User::factory()->create(['email' => 'login@example.test', 'password' => 'secret123']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $sessionId = $this->app['session']->getId();
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect(route('students.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId, $this->app['session']->getId());
    }

    public function test_users_can_only_manage_their_own_courses_and_admins_can_manage_all(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());

        $this->actingAs($other);
        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->courseData())->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $this->get(route('courses.show', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseData(['name' => 'Admin Updated']))->assertRedirect();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'user_id' => $owner->id, 'name' => 'Admin Updated']);
    }

    private function courseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Web Development',
            'description' => 'Build modern web applications.',
            'duration' => 12,
            'fee' => '1250.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ], $overrides);
    }
}
