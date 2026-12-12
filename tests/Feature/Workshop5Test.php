<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_course_search_or_student_data(): void
    {
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->get(route('students.data'))->assertRedirect(route('login'));
    }

    public function test_course_search_only_returns_the_authenticated_users_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owner->courses()->create($this->courseData('Laravel Basics'));
        $owner->courses()->create($this->courseData('PHP Fundamentals'));
        $other->courses()->create($this->courseData('Laravel Secrets'));

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'Laravel Secrets']);
    }

    public function test_course_search_returns_all_matching_courses_for_an_admin(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $owner->courses()->create($this->courseData('Laravel Basics'));
        $admin->courses()->create($this->courseData('Laravel Advanced'));
        $owner->courses()->create($this->courseData('Python Basics'));

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonFragment(['name' => 'Laravel Advanced'])
            ->assertJsonMissing(['name' => 'Python Basics']);
    }

    public function test_course_search_without_a_term_returns_all_visible_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owner->courses()->create($this->courseData('Owned Course'));
        $owner->courses()->create($this->courseData('Another Owned Course'));
        $other->courses()->create($this->courseData('Other Course'));

        $this->actingAs($owner)
            ->getJson(route('courses.search'))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonMissing(['name' => 'Other Course']);
    }

    public function test_students_data_returns_the_first_page_with_pagination_details(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 15; $index++) {
            Student::create($this->studentData("Student {$index}", "student{$index}@example.com"));
        }

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJson([
                'current_page' => 1,
                'last_page' => 2,
            ]);
    }

    public function test_students_data_returns_the_next_page(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 15; $index++) {
            Student::create($this->studentData("Student {$index}", "student{$index}@example.com"));
        }

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonCount(5, 'students')
            ->assertJson([
                'current_page' => 2,
                'last_page' => 2,
            ]);
    }

    public function test_students_data_filters_by_student_name(): void
    {
        $user = User::factory()->create();

        Student::create($this->studentData('John Doe', 'john@example.com'));
        Student::create($this->studentData('Jane Smith', 'jane@example.com'));

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'John']))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'John Doe'])
            ->assertJson([
                'current_page' => 1,
                'last_page' => 1,
            ]);
    }

    public function test_students_data_returns_no_results_for_an_unmatched_search(): void
    {
        $user = User::factory()->create();

        Student::create($this->studentData('John Doe', 'john@example.com'));

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'Missing']))
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJson([
                'current_page' => 1,
                'last_page' => 1,
            ]);
    }

    public function test_student_index_does_not_render_students_on_the_server(): void
    {
        $user = User::factory()->create();

        Student::create($this->studentData('Hidden Student', 'hidden@example.com'));

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body')
            ->assertDontSee('Hidden Student');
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

    private function studentData(string $name = 'Sample Student', string $email = 'student@example.com'): array
    {
        return [
            'name' => $name,
            'email' => $email,
            'phone' => '0123456789',
            'address' => 'Somewhere',
            'date_of_birth' => '2000-01-01',
        ];
    }
}
