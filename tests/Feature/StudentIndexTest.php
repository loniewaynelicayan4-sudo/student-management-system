<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentIndexTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(array $attributes = []): Student
    {
        return Student::create(array_merge([
            'student_id' => '2026-0001',
            'full_name' => 'Alice Santos',
            'course' => 'BSIT',
            'year' => '3',
            'section' => 'B',
            'status' => 'Active',
        ], $attributes));
    }

    public function test_guests_cannot_view_the_student_list(): void
    {
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_students_can_be_searched_across_their_fields(): void
    {
        $this->actingAs(User::factory()->create());

        $this->makeStudent(['student_id' => '2026-0001', 'full_name' => 'Alice Santos', 'course' => 'BSIT']);
        $this->makeStudent(['student_id' => '2026-0002', 'full_name' => 'Bob Cruz', 'course' => 'BSED']);

        $this->get(route('students.index', ['q' => 'BSIT']))
            ->assertOk()
            ->assertSee('Alice Santos')
            ->assertDontSee('Bob Cruz');
    }

    public function test_students_can_be_sorted_by_a_whitelisted_column(): void
    {
        $this->actingAs(User::factory()->create());

        $this->makeStudent(['student_id' => '2026-0001', 'full_name' => 'Zara Lim']);
        $this->makeStudent(['student_id' => '2026-0002', 'full_name' => 'Aaron Reyes']);

        $this->get(route('students.index', ['sort' => 'full_name', 'direction' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Aaron Reyes', 'Zara Lim']);
    }

    public function test_year_is_sorted_numerically_rather_than_as_text(): void
    {
        $this->actingAs(User::factory()->create());

        $this->makeStudent(['student_id' => '2026-0001', 'full_name' => 'Tenth Year Student', 'year' => '10']);
        $this->makeStudent(['student_id' => '2026-0002', 'full_name' => 'Second Year Student', 'year' => '2']);

        $this->get(route('students.index', ['sort' => 'year:asc']))
            ->assertOk()
            ->assertSeeInOrder(['Second Year Student', 'Tenth Year Student']);
    }

    public function test_an_unknown_sort_column_falls_back_to_the_default_order(): void
    {
        $this->actingAs(User::factory()->create());

        $this->makeStudent();

        $this->get(route('students.index', ['sort' => 'password', 'direction' => 'asc']))
            ->assertOk()
            ->assertSee('Alice Santos');
    }
}
