<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_shows_projects_list()
    {
        Project::factory(3)->create();

        $response = $this->get(route('projects.index'));

        $response->assertStatus(200);
        $response->assertViewHas('projects');
    }

    /** @test */
    public function authenticated_user_can_create_project()
    {
        $response = $this->actingAs($this->user)
            ->get(route('projects.create'));

        $response->assertStatus(200);
    }

    /** @test */
    public function authenticated_user_can_store_project()
    {
        $response = $this->actingAs($this->user)
            ->post(route('projects.store'), [
                'title' => 'Test Project',
            ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertDatabaseHas('projects', ['title' => 'Test Project']);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_project()
    {
        $response = $this->get(route('projects.create'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function project_title_is_required()
    {
        $response = $this->actingAs($this->user)
            ->post(route('projects.store'), [
                'title' => '',
            ]);

        $response->assertSessionHasErrors('title');
    }

    /** @test */
    public function it_shows_project_details()
    {
        $project = Project::factory()->create();

        $response = $this->get(route('projects.show', $project->id));

        $response->assertStatus(200);
        $response->assertViewHas('project');
    }

    /** @test */
    public function authenticated_user_can_delete_project()
    {
        $project = Project::factory()->create();

        $response = $this->actingAs($this->user)
            ->delete(route('projects.destroy', $project->id));

        $response->assertRedirect(route('projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
