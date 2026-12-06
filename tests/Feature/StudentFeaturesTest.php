<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentFeaturesTest extends TestCase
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

    public function test_the_list_can_be_filtered_by_status(): void
    {
        $this->actingAs(User::factory()->create());

        $this->makeStudent(['student_id' => '2026-0001', 'full_name' => 'Active Student', 'status' => 'Active']);
        $this->makeStudent(['student_id' => '2026-0002', 'full_name' => 'Inactive Student', 'status' => 'Inactive']);

        $this->get(route('students.index', ['status' => 'Inactive']))
            ->assertOk()
            ->assertSee('Inactive Student')
            ->assertDontSee('Active Student');
    }

    public function test_the_stats_reflect_all_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->makeStudent(['student_id' => '2026-0001', 'course' => 'BSIT', 'status' => 'Active']);
        $this->makeStudent(['student_id' => '2026-0002', 'course' => 'BSED', 'status' => 'Inactive']);
        $this->makeStudent(['student_id' => '2026-0003', 'course' => 'BSIT', 'status' => 'Active']);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats) => $stats === [
                'total' => 3,
                'active' => 2,
                'inactive' => 1,
                'courses' => 2,
            ]);
    }
}
