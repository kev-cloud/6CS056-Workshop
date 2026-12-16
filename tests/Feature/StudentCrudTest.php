<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_student_can_be_created_viewed_updated_and_deleted(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Asha Rai',
            'email' => 'asha@example.test',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ]);

        $student = Student::firstOrFail();
        $response->assertRedirect(route('students.show', $student));
        $this->assertDatabaseHas('students', ['email' => 'asha@example.test']);
        $this->get(route('students.show', $student))->assertOk()->assertSee('Asha Rai');

        $this->put(route('students.update', $student), [
            'name' => 'Asha K. Rai',
            'email' => 'asha@example.test',
            'phone' => '9811111111',
            'address' => 'Lalitpur',
            'date_of_birth' => '2000-01-15',
        ])->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Asha K. Rai',
            'phone' => '9811111111',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_input_is_validated_and_duplicate_emails_are_rejected(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'taken@example.test',
            'phone' => '9800000000',
        ]);

        $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => '',
                'email' => 'taken@example.test',
                'phone' => '',
                'date_of_birth' => '2099-01-01',
            ])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone', 'date_of_birth']);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_update_rejects_an_email_used_by_another_student(): void
    {
        $student = Student::create([
            'name' => 'First Student',
            'email' => 'first@example.test',
            'phone' => '9800000000',
        ]);
        Student::create([
            'name' => 'Second Student',
            'email' => 'second@example.test',
            'phone' => '9811111111',
        ]);

        $this->from(route('students.edit', $student))
            ->put(route('students.update', $student), [
                'name' => $student->name,
                'email' => 'second@example.test',
                'phone' => $student->phone,
            ])
            ->assertRedirect(route('students.edit', $student))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'first@example.test',
        ]);
    }

    public function test_student_page_loads_without_students_and_data_endpoint_searches_and_paginates(): void
    {
        Student::factory()->count(11)->create(['name' => 'Searchable Learner']);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Searchable Learner')
            ->assertSee('student-table-body');

        $firstPage = $this->getJson(route('students.data', ['search' => 'Searchable', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $secondPage = $this->getJson(route('students.data', ['search' => 'Searchable', 'page' => 2]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);
    }
}
