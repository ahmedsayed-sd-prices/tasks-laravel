<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_and_list(): void
    {
        $this->postJson('/api/tasks', ['title' => 'اشتري خبز'])
            ->assertCreated()->assertJsonPath('title', 'اشتري خبز')->assertJsonPath('done', false);
        $this->getJson('/api/tasks')->assertOk()->assertJsonCount(1);
    }

    public function test_title_required(): void
    {
        $this->postJson('/api/tasks', [])->assertStatus(422)->assertJsonValidationErrors('title');
    }

    public function test_update_and_delete(): void
    {
        $t = Task::factory()->create();
        $this->patchJson("/api/tasks/{$t->id}", ['done' => true])->assertOk()->assertJsonPath('done', true);
        $this->deleteJson("/api/tasks/{$t->id}")->assertNoContent();
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_web_page_renders_and_toggles(): void
    {
        $t = Task::factory()->create(['title' => 'مهمة تجريبية']);
        $this->get('/')->assertOk()->assertSee('مهمة تجريبية');
        $this->post("/tasks/{$t->id}/toggle")->assertRedirect('/');
        $this->assertTrue($t->fresh()->done);
    }
}
