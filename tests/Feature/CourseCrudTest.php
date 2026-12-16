<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_course_can_be_created_viewed_updated_and_deleted(): void
    {
        $response = $this->post(route('courses.store'), $this->courseData());
        $course = Course::firstOrFail();

        $response->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', [
            'name' => 'Web Development',
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
        $this->get(route('courses.show', $course))->assertOk()->assertSee('Web Development');

        $this->put(route('courses.update', $course), $this->courseData([
            'name' => 'Advanced Web Development',
            'is_active' => '0',
        ]))->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Advanced Web Development',
            'is_active' => false,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_filters_can_be_combined_and_invalid_difficulty_is_rejected(): void
    {
        $this->user->courses()->create($this->courseData(['name' => 'Active Web', 'difficulty' => 'Easy']));
        $this->user->courses()->create($this->courseData([
            'name' => 'Archived Web',
            'difficulty' => 'Easy',
            'is_active' => '0',
        ]));
        $this->user->courses()->create($this->courseData(['name' => 'Active Design', 'difficulty' => 'Hard']));

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Active Web')
            ->assertSee('Archived Web');

        $this->get(route('courses.index', [
            'search' => 'Web',
            'difficulty' => 'Easy',
            'active' => '0',
        ]))
            ->assertOk()
            ->assertSee('Archived Web')
            ->assertDontSee('Active Web')
            ->assertDontSee('Active Design');

        $this->get(route('courses.index', ['difficulty' => 'Expert']))
            ->assertSessionHasErrors('difficulty');
    }

    public function test_course_requires_a_supported_difficulty_and_valid_values(): void
    {
        $this->from(route('courses.create'))
            ->post(route('courses.store'), $this->courseData([
                'difficulty' => 'Expert',
                'duration' => 0,
                'fee' => -5,
            ]))
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['difficulty', 'duration', 'fee']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_search_is_server_side_and_scoped_to_the_user(): void
    {
        $this->user->courses()->create($this->courseData(['name' => 'Laravel Basics']));

        $otherUser = User::factory()->create();
        $otherUser->courses()->create($this->courseData(['name' => 'Laravel Advanced']));

        $this->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'Laravel Advanced']);
    }

    public function test_admin_course_search_can_find_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $firstUser->courses()->create($this->courseData(['name' => 'Laravel Basics']));
        $secondUser->courses()->create($this->courseData(['name' => 'Laravel Advanced']));

        $this->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    private function courseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Web Development',
            'description' => 'Build and deploy modern web applications.',
            'duration' => 12,
            'fee' => '1250.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ], $overrides);
    }
}
