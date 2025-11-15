<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_can_list_students(): void
    {
        Student::factory()->count(5)->create();

        $response = $this->getJson('/api/students');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'student_id', 'class', 'section'],
                ],
                'meta',
            ]);
    }

    public function test_can_create_student(): void
    {
        $studentData = [
            'name' => 'John Doe',
            'student_id' => 'STU001',
            'class' => '10A',
            'section' => 'A',
        ];

        $response = $this->postJson('/api/students', $studentData);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'data'])
            ->assertJson(['data' => $studentData]);

        $this->assertDatabaseHas('students', $studentData);
    }

    public function test_can_update_student(): void
    {
        $student = Student::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'class' => '11A',
        ];

        $response = $this->putJson("/api/students/{$student->id}", $updateData);

        $response->assertStatus(200);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Name',
            'class' => '11A',
        ]);
    }

    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create();

        $response = $this->deleteJson("/api/students/{$student->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_validation_fails_for_invalid_data(): void
    {
        $response = $this->postJson('/api/students', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'student_id', 'class', 'section']);
    }
}
