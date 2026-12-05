<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $response->assertRedirect(route('courses.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'role' => 'user',
        ]);
    }

    public function test_registration_validation_rejects_invalid_input(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->post('/register', [
            'name' => 'Duplicate',
            'email' => 'existing@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'name' => 'Invalid Email',
            'email' => 'not-an-email',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'name' => 'Mismatch',
            'email' => 'mismatch@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Different@123',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_new_users_receive_the_user_role_and_cannot_choose_admin(): void
    {
        $this->post('/register', [
            'name' => 'Role Test',
            'email' => 'role@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'role@example.com',
            'role' => 'user',
        ]);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => 'Password@123',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password@123',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_invalid_credentials_with_generic_error(): void
    {
        $user = User::factory()->create([
            'password' => 'Password@123',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'missing@example.com',
            'password' => 'Password@123',
        ])->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

        $this->assertGuest();
    }

    public function test_guest_cannot_access_protected_routes(): void
    {
        foreach (['/courses', '/courses/create', '/students', '/students/create'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_user_can_logout_and_protected_routes_become_unavailable(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
    }

    public function test_session_is_regenerated_after_successful_login(): void
    {
        $user = User::factory()->create([
            'password' => 'Password@123',
        ]);

        $this->get('/login');
        $before = session()->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password@123',
        ]);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_passwords_are_hashed_and_not_stored_as_plain_text(): void
    {
        $this->post('/register', [
            'name' => 'Hash Test',
            'email' => 'hash@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $user = User::where('email', 'hash@example.com')->firstOrFail();

        $this->assertNotSame('Password@123', $user->password);
        $this->assertTrue(Hash::check('Password@123', $user->password));
    }

    public function test_user_cannot_view_edit_update_or_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = $owner->courses()->create($this->courseData('Owner Course'));

        $this->actingAs($other)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($other)->get(route('courses.edit', $course))->assertForbidden();
        $this->actingAs($other)->put(route('courses.update', $course), $this->courseData('Hijacked'))->assertForbidden();
        $this->actingAs($other)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Owner Course',
            'user_id' => $owner->id,
        ]);
    }

    public function test_user_only_sees_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owner->courses()->create($this->courseData('Owned Course'));
        $other->courses()->create($this->courseData('Other Course'));

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertSee('Owned Course')
            ->assertDontSee('Other Course');
    }

    public function test_admin_can_manage_every_users_course(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData('Admin Managed'));

        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
        $this->actingAs($admin)->get(route('courses.edit', $course))->assertOk();

        $this->actingAs($admin)
            ->put(route('courses.update', $course), $this->courseData('Updated By Admin'))
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated By Admin',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_sees_all_courses_and_can_access_shared_students(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $student = Student::create($this->studentData());

        $owner->courses()->create($this->courseData('Owner Course'));
        $admin->courses()->create($this->courseData('Admin Course'));

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertSee('Owner Course')
            ->assertSee('Admin Course');

        $this->actingAs($admin)->get(route('students.index'))->assertOk();
        $this->actingAs($admin)->get(route('students.show', $student))->assertOk();
    }

    public function test_course_is_created_with_the_authenticated_user_id(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), $this->courseData('New Course') + [
                'user_id' => $other->id,
            ])
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'New Course',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseMissing('courses', [
            'name' => 'New Course',
            'user_id' => $other->id,
        ]);
    }

    public function test_regular_users_can_access_shared_students(): void
    {
        $user = User::factory()->create();
        $student = Student::create($this->studentData());

        $this->actingAs($user)->get(route('students.index'))->assertOk();
        $this->actingAs($user)->get(route('students.show', $student))->assertOk();
        $this->actingAs($user)->get(route('students.create'))->assertOk();
    }

    public function test_navbar_displays_links_based_on_authentication_status(): void
    {
        $user = User::factory()->create();

        $this->get(route('login'))
            ->assertSee('Register')
            ->assertSee('Login')
            ->assertDontSee('Log Out');

        $this->actingAs($user)
            ->get(route('courses.index'))
            ->assertSee('Courses')
            ->assertSee('Students')
            ->assertSee('Log Out')
            ->assertDontSee('Register');
    }

    public function test_logout_is_not_available_as_a_get_request(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/logout')
            ->assertStatus(405);
    }

    public function test_admin_seeder_creates_admin_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('Admin', $admin->name);
        $this->assertSame('admin', $admin->role);
        $this->assertNotSame('Admin@123', $admin->password);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
    }

    private function courseData(string $name = 'Sample Course'): array
    {
        return [
            'name' => $name,
            'description' => 'Sample description',
            'duration' => 4,
            'fee' => 100.00,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ];
    }

    private function studentData(): array
    {
        return [
            'name' => 'Shared Student',
            'email' => 'student@example.com',
            'phone' => '0123456789',
            'address' => 'Somewhere',
            'date_of_birth' => '2000-01-01',
        ];
    }
}
