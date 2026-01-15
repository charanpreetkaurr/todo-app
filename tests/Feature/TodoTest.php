<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_todos_page()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('todos.index'));

        $response->assertStatus(200);
        $response->assertSee('My To-Dos');
    }

    public function test_user_can_create_todo()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('todos.store'), [
            'title' => 'New Task',
            'description' => 'Test Description',
            'status' => 'pending',
            'due_date' => now()->addDay()->toDateTimeString(),
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('todos', [
            'title' => 'New Task',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_update_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::create([
            'title' => 'Old Title',
            'user_id' => $user->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($user)->put(route('todos.update', $todo), [
            'title' => 'New Title',
            'status' => 'completed',
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'New Title',
            'status' => 'completed',
        ]);
    }

    public function test_user_can_delete_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::create([
            'title' => 'To delete',
            'user_id' => $user->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($user)->delete(route('todos.destroy', $todo));

        $response->assertRedirect(route('todos.index'));
        $this->assertSoftDeleted($todo);
    }

    public function test_user_cannot_view_others_todos()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $todo = Todo::create([
            'title' => 'User 1 Todo',
            'user_id' => $user1->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($user2)->get(route('todos.show', $todo));

        $response->assertForbidden();
    }
}
