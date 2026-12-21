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

        // Create a regular user for the tests.
        $this->user = User::factory()->create([
            'role' => 'user',
        ]);

        // Authenticate the user before each test.
        $this->actingAs($this->user);
    }

    /**
     * Default valid course data.
     */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Fundamentals',
            'description' => 'Routing, Blade and Eloquent.',
            'duration' => 8,
            'fee' => '15000.50',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ], $overrides);
    }

    /**
     * Test that the course list shows an empty state.
     */
    public function test_list_page_shows_empty_state(): void
    {
        $this->get('/courses')
            ->assertOk()
            ->assertSee('No courses found');
    }

    /**
     * Test that the create form renders.
     */
    public function test_create_form_renders(): void
    {
        $this->get('/courses/create')
            ->assertOk()
            ->assertSee('Create Course')
            ->assertSee('name="name"', false)
            ->assertSee('name="duration"', false)
            ->assertSee('name="fee"', false)
            ->assertSee('name="difficulty"', false)
            ->assertSee('name="is_active"', false);
    }

    /**
     * Test that a user can create a course.
     */
    public function test_course_can_be_created(): void
    {
        $this->post('/courses', $this->validData())
            ->assertRedirect('/courses')
            ->assertSessionHas('success');

        $course = Course::firstOrFail();

        $this->assertSame('Laravel Fundamentals', $course->name);
        $this->assertSame(8, $course->duration);
        $this->assertSame('15000.50', $course->fee);
        $this->assertSame($this->user->id, $course->user_id);
        $this->assertTrue($course->is_active);

        $this->get('/courses')
            ->assertSee('Laravel Fundamentals')
            ->assertSee('15,000.50');
    }

    /**
     * Test that an unchecked active checkbox saves an inactive course.
     */
    public function test_unchecked_active_box_saves_inactive_course(): void
    {
        $this->post(
            '/courses',
            $this->validData(['is_active' => '0'])
        )->assertRedirect('/courses');

        $course = Course::firstOrFail();

        $this->assertFalse($course->is_active);
    }

    /**
     * Test course creation validation.
     */
    public function test_create_validates_input(): void
    {
        $this->post('/courses', [
            'duration' => 0,
            'fee' => -5,
            'difficulty' => 'impossible',
        ])->assertSessionHasErrors([
            'name',
            'duration',
            'fee',
            'difficulty',
        ]);

        $this->assertDatabaseCount('courses', 0);
    }

    /**
     * Test that course detail and edit pages render.
     */
    public function test_course_detail_and_edit_pages_render(): void
    {
        $course = $this->user->courses()->create(
            $this->validData()
        );

        $this->get("/courses/{$course->id}")
            ->assertOk()
            ->assertSee('Routing, Blade and Eloquent.');

        $this->get("/courses/{$course->id}/edit")
            ->assertOk()
            ->assertSee('value="Medium" selected', false);
    }

    /**
     * Test that a missing course returns 404.
     */
    public function test_missing_course_returns_404(): void
    {
        $this->get('/courses/999')
            ->assertNotFound();
    }

    /**
     * Test that a user can update their own course.
     */
    public function test_course_can_be_updated(): void
    {
        $course = $this->user->courses()->create(
            $this->validData()
        );

        $this->put(
            "/courses/{$course->id}",
            $this->validData([
                'difficulty' => 'Hard',
                'is_active' => '0',
            ])
        )
            ->assertRedirect("/courses/{$course->id}")
            ->assertSessionHas('success');

        $course->refresh();

        $this->assertSame('Hard', $course->difficulty);
        $this->assertFalse($course->is_active);
    }

    /**
     * Test that a user can delete their own course.
     */
    public function test_course_can_be_deleted(): void
    {
        $course = $this->user->courses()->create(
            $this->validData()
        );

        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }

    /**
     * Test that a regular user cannot manage another user's course.
     */
    public function test_regular_user_cannot_access_another_users_course(): void
    {
        $anotherUser = User::factory()->create([
            'role' => 'user',
        ]);

        $course = $anotherUser->courses()->create(
            $this->validData()
        );

        $this->get("/courses/{$course->id}")
            ->assertForbidden();

        $this->get("/courses/{$course->id}/edit")
            ->assertForbidden();

        $this->put(
            "/courses/{$course->id}",
            $this->validData()
        )->assertForbidden();

        $this->delete("/courses/{$course->id}")
            ->assertForbidden();
    }

    /**
     * Test that an administrator can access another user's course.
     */
    public function test_admin_can_access_another_users_course(): void
    {
        $anotherUser = User::factory()->create([
            'role' => 'user',
        ]);

        $course = $anotherUser->courses()->create(
            $this->validData()
        );

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $this->get("/courses/{$course->id}")
            ->assertOk();

        $this->get("/courses/{$course->id}/edit")
            ->assertOk();
    }

    /**
     * Test that a regular user sees only their own courses.
     */
    public function test_regular_user_sees_only_their_own_courses(): void
    {
        $this->user->courses()->create(
            $this->validData([
                'name' => 'My Course',
            ])
        );

        $anotherUser = User::factory()->create([
            'role' => 'user',
        ]);

        $anotherUser->courses()->create(
            $this->validData([
                'name' => 'Other User Course',
            ])
        );

        $this->actingAs($this->user);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('My Course')
            ->assertDontSee('Other User Course');
    }

    /**
     * Test that an administrator can see all courses.
     */
    public function test_admin_can_see_all_courses(): void
    {
        $this->user->courses()->create(
            $this->validData([
                'name' => 'Regular User Course',
            ])
        );

        $anotherUser = User::factory()->create([
            'role' => 'user',
        ]);

        $anotherUser->courses()->create(
            $this->validData([
                'name' => 'Another User Course',
            ])
        );

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Regular User Course')
            ->assertSee('Another User Course');
    }
}
