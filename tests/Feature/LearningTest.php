<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\LearningPlan;
use App\Models\LearningMilestone;
use App\Models\LearningLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_learning_index_can_be_rendered(): void
    {
        LearningPlan::create([
            'title' => 'Learn Three.js',
            'skill_category' => 'Web Dev',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.learning.index'));

        $response->assertStatus(200);
        $response->assertSee('Learn Three.js');
    }

    public function test_learning_plan_can_be_created(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.learning.store'), [
            'title' => 'Master Blender',
            'skill_category' => '3D',
            'status' => 'todo',
            'priority' => 'medium',
            'difficulty' => 'intermediate',
            'tags' => 'Blender, 3D Modeling, Animation',
            'milestones' => ['Interface Basics', 'Low Poly Modeling', 'Lighting & Shading'],
        ]);

        $response->assertRedirect(route('admin.learning.index'));
        $this->assertDatabaseHas('learning_plans', [
            'title' => 'Master Blender',
            'skill_category' => '3D',
        ]);

        $plan = LearningPlan::where('title', 'Master Blender')->first();
        $this->assertCount(3, $plan->milestones);
    }

    public function test_learning_plan_show_can_be_rendered(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Learn Rust',
            'skill_category' => 'Programming',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.learning.show', $plan));

        $response->assertStatus(200);
        $response->assertSee('Learn Rust');
    }

    public function test_learning_plan_can_be_updated(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Learn Rust',
            'skill_category' => 'Programming',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.learning.update', $plan), [
            'title' => 'Master Rust Advanced',
            'skill_category' => 'Systems Programming',
            'status' => 'done',
            'priority' => 'high',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('learning_plans', [
            'id' => $plan->id,
            'title' => 'Master Rust Advanced',
            'status' => 'done',
            'progress' => 100,
        ]);
    }

    public function test_learning_plan_status_can_be_updated_via_ajax(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Learn Tailwind',
            'skill_category' => 'CSS',
            'status' => 'todo',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.learning.status', $plan), [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['ok' => true]);
        $this->assertEquals('in_progress', $plan->fresh()->status);
    }

    public function test_learning_plan_progress_can_be_updated_via_ajax(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Learn Docker',
            'skill_category' => 'DevOps',
            'status' => 'in_progress',
            'priority' => 'medium',
            'progress' => 20,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.learning.progress', $plan), [
            'progress' => 80,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['ok' => true, 'progress' => 80]);
        $this->assertEquals(80, $plan->fresh()->progress);
    }

    public function test_learning_milestones_crud(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Milestone Test Plan',
            'skill_category' => 'General',
            'status' => 'in_progress',
            'priority' => 'low',
        ]);

        // Add milestone
        $response = $this->actingAs($this->admin)->postJson(route('admin.learning.milestones.store', $plan), [
            'title' => 'First Milestone',
        ]);
        $response->assertStatus(200);
        $response->assertJson(['ok' => true]);
        $this->assertDatabaseHas('learning_milestones', [
            'learning_plan_id' => $plan->id,
            'title' => 'First Milestone',
        ]);

        $milestone = LearningMilestone::where('title', 'First Milestone')->first();

        // Toggle milestone
        $toggleResponse = $this->actingAs($this->admin)->patchJson(route('admin.learning.milestones.update', $milestone));
        $toggleResponse->assertStatus(200);
        $toggleResponse->assertJson(['ok' => true, 'is_completed' => true]);
        $this->assertTrue($milestone->fresh()->is_completed);

        // Delete milestone
        $delResponse = $this->actingAs($this->admin)->deleteJson(route('admin.learning.milestones.destroy', $milestone));
        $delResponse->assertStatus(200);
        $this->assertDatabaseMissing('learning_milestones', ['id' => $milestone->id]);
    }

    public function test_learning_log_can_be_added_and_deleted(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Log Test Plan',
            'skill_category' => 'General',
            'status' => 'in_progress',
            'priority' => 'low',
            'actual_hours' => 2.0,
            'completed_sessions' => 1,
        ]);

        $logResponse = $this->actingAs($this->admin)->postJson(route('admin.learning.logs.store', $plan), [
            'log_date' => '2024-03-01',
            'hours_spent' => 2.5,
            'progress_before' => 10,
            'progress_after' => 30,
            'note' => 'Worked on exercises',
            'mood' => 'great',
        ]);

        $logResponse->assertStatus(200);
        $logResponse->assertJson(['ok' => true]);
        $this->assertDatabaseHas('learning_logs', [
            'learning_plan_id' => $plan->id,
            'hours_spent' => 2.5,
        ]);

        $this->assertEquals(4.5, (float) $plan->fresh()->actual_hours);

        $log = LearningLog::where('learning_plan_id', $plan->id)->first();

        // Delete log
        $delResponse = $this->actingAs($this->admin)->deleteJson(route('admin.learning.logs.destroy', $log));
        $delResponse->assertStatus(200);
        $this->assertDatabaseMissing('learning_logs', ['id' => $log->id]);
        $this->assertEquals(2.0, (float) $plan->fresh()->actual_hours);
    }

    public function test_learning_plan_can_be_promoted_to_portfolio(): void
    {
        $category = Category::create(['name' => 'Design', 'slug' => 'design']);

        $plan = LearningPlan::create([
            'title' => 'Figma to Code',
            'skill_category' => 'Design',
            'status' => 'done',
            'priority' => 'high',
            'tags' => ['Figma', 'HTML', 'CSS'],
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.learning.promote', $plan), [
            'title' => 'Figma to Code Portfolio Item',
            'category_id' => $category->id,
            'status' => 'published',
            'year' => 2024,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['ok' => true]);

        $this->assertDatabaseHas('portfolios', [
            'title' => 'Figma to Code Portfolio Item',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $this->assertTrue($plan->fresh()->promoted_to_portfolio);
    }

    public function test_learning_plan_can_be_deleted(): void
    {
        $plan = LearningPlan::create([
            'title' => 'Delete Me Plan',
            'skill_category' => 'General',
            'status' => 'todo',
            'priority' => 'low',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.learning.destroy', $plan));

        $response->assertRedirect(route('admin.learning.index'));
        $this->assertDatabaseMissing('learning_plans', ['id' => $plan->id]);
    }
}
