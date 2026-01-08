<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_shows_services_list()
    {
        Service::factory(3)->create();

        $response = $this->get(route('services.index'));

        $response->assertStatus(200);
        $response->assertViewHas('services');
    }

    /** @test */
    public function authenticated_user_can_access_create_form()
    {
        $response = $this->actingAs($this->user)
            ->get(route('services.create'));

        $response->assertStatus(200);
    }

    /** @test */
    public function title_is_required_when_storing_service()
    {
        $response = $this->actingAs($this->user)
            ->post(route('services.store'), [
                'title' => '',
                'description' => 'Test Description',
                'image' => null,
            ]);

        $response->assertSessionHasErrors('title');
    }

    /** @test */
    public function description_is_required_when_storing_service()
    {
        $response = $this->actingAs($this->user)
            ->post(route('services.store'), [
                'title' => 'Test Service',
                'description' => '',
                'image' => null,
            ]);

        $response->assertSessionHasErrors('description');
    }

    /** @test */
    public function authenticated_user_can_update_service()
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->user)
            ->patch(route('services.update', $service->id), [
                'title' => 'Updated Title',
                'description' => 'Updated Description',
            ]);

        $response->assertRedirect(route('services.index'));
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Updated Title'
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_service()
    {
        $response = $this->get(route('services.create'));

        $response->assertRedirect(route('login'));
    }
}
