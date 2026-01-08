<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_shows_categories_list()
    {
        Category::factory(3)->create();

        $response = $this->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertViewHas('categories');
    }

    /** @test */
    public function authenticated_user_can_access_create_form()
    {
        $response = $this->actingAs($this->user)
            ->get(route('categories.create'));

        $response->assertStatus(200);
    }

    /** @test */
    public function title_is_required_when_creating_category()
    {
        $response = $this->actingAs($this->user)
            ->post(route('categories.store'), [
                'title' => '',
                'images' => null,
            ]);

        $response->assertSessionHasErrors('title');
    }

    /** @test */
    public function title_must_be_unique()
    {
        Category::factory()->create(['title' => 'Existing Category']);

        $response = $this->actingAs($this->user)
            ->post(route('categories.store'), [
                'title' => 'Existing Category',
                'images' => null,
            ]);

        $response->assertSessionHasErrors('title');
    }

    /** @test */
    public function authenticated_user_can_update_category()
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)
            ->patch(route('categories.update', $category->id), [
                'title' => 'Updated Title',
            ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'title' => 'Updated Title'
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_category()
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)
            ->delete(route('categories.destroy', $category->id));

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /** @test */
    public function unauthenticated_user_cannot_delete_category()
    {
        $category = Category::factory()->create();

        $response = $this->delete(route('categories.destroy', $category->id));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
