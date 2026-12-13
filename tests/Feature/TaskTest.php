<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Skenario Pengujian Akhir UAS (Modul Bagian 3, langkah 6).
 */
class TaskTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private User $dimas;
    private User $siti;
    private Task $tugasDimas;
    private Task $tugasSiti;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::factory()->create(['role' => 'manager']);
        $this->dimas = User::factory()->create(['role' => 'staff', 'name' => 'Dimas Pratama']);
        $this->siti = User::factory()->create(['role' => 'staff', 'name' => 'Siti Rahmawati']);

        $this->tugasDimas = Task::create([
            'user_id' => $this->dimas->id, 'title' => 'Tugas Dimas', 'priority' => 'high',
            'status' => 'todo', 'deadline' => '2026-12-20',
        ]);
        $this->tugasSiti = Task::create([
            'user_id' => $this->siti->id, 'title' => 'Tugas Siti', 'priority' => 'low',
            'status' => 'done', 'deadline' => '2026-12-18',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_manager_sees_all_tasks_and_can_filter_by_status(): void
    {
        $this->actingAs($this->manager)->get('/tasks')
            ->assertOk()->assertSee('Tugas Dimas')->assertSee('Tugas Siti')->assertSee('+ Tambah Tugas');

        $this->actingAs($this->manager)->get('/tasks?status=done')
            ->assertOk()->assertSee('Tugas Siti')->assertDontSee('Tugas Dimas');
    }

    public function test_manager_can_create_update_and_delete_task(): void
    {
        $this->actingAs($this->manager)->get('/tasks/create')->assertOk()->assertSee('Dimas Pratama');

        $this->actingAs($this->manager)->post('/tasks', [
            'user_id' => $this->dimas->id, 'title' => 'Tugas Baru', 'description' => 'Deskripsi',
            'priority' => 'medium', 'status' => 'todo', 'deadline' => '2026-12-30',
        ])->assertRedirect('/tasks')->assertSessionHas('success');
        $this->assertDatabaseHas('tasks', ['title' => 'Tugas Baru', 'user_id' => $this->dimas->id]);

        $this->actingAs($this->manager)->put("/tasks/{$this->tugasDimas->id}", [
            'user_id' => $this->siti->id, 'title' => 'Tugas Dimas (revisi)', 'priority' => 'low',
            'status' => 'in_progress', 'deadline' => '2026-12-25',
        ])->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $this->tugasDimas->id, 'user_id' => $this->siti->id, 'status' => 'in_progress']);

        $this->actingAs($this->manager)->delete("/tasks/{$this->tugasSiti->id}")->assertRedirect('/tasks');
        $this->assertDatabaseMissing('tasks', ['id' => $this->tugasSiti->id]);
    }

    public function test_store_validates_input(): void
    {
        $this->actingAs($this->manager)->post('/tasks', [
            'user_id' => 999, 'title' => '', 'priority' => 'urgent', 'status' => 'x',
        ])->assertSessionHasErrors(['user_id', 'title', 'priority', 'status']);
    }

    public function test_staff_only_sees_own_tasks_without_manager_buttons(): void
    {
        $this->actingAs($this->dimas)->get('/tasks')
            ->assertOk()->assertSee('Tugas Dimas')->assertDontSee('Tugas Siti')
            ->assertDontSee('+ Tambah Tugas')->assertDontSee('Hapus')->assertSee('Mode Staff');
    }

    public function test_staff_can_only_update_status_of_own_task(): void
    {
        $this->actingAs($this->dimas)->get("/tasks/{$this->tugasDimas->id}/edit")->assertOk();

        // Kolom selain status diabaikan untuk staff
        $this->actingAs($this->dimas)->put("/tasks/{$this->tugasDimas->id}", [
            'status' => 'done', 'title' => 'Diubah Staff', 'user_id' => $this->siti->id,
        ])->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'id' => $this->tugasDimas->id, 'status' => 'done', 'title' => 'Tugas Dimas', 'user_id' => $this->dimas->id,
        ]);
    }

    public function test_staff_cannot_access_other_staff_task_or_manager_routes(): void
    {
        $this->actingAs($this->dimas)->get("/tasks/{$this->tugasSiti->id}/edit")->assertForbidden();
        $this->actingAs($this->dimas)->put("/tasks/{$this->tugasSiti->id}", ['status' => 'todo'])->assertForbidden();
        $this->actingAs($this->dimas)->get('/tasks/create')->assertForbidden();
        $this->actingAs($this->dimas)->post('/tasks', [])->assertForbidden();
        $this->actingAs($this->dimas)->delete("/tasks/{$this->tugasDimas->id}")->assertForbidden();
    }

    public function test_pdf_report_is_generated_per_role(): void
    {
        $response = $this->actingAs($this->manager)->get('/tasks/pdf');
        $response->assertOk()->assertHeader('content-type', 'application/pdf');

        $response = $this->actingAs($this->dimas)->get('/tasks/pdf?status=todo');
        $response->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_dashboard_shows_summary_per_role(): void
    {
        $this->actingAs($this->manager)->get('/dashboard')
            ->assertOk()->assertSee('Beban Kerja Staff')->assertSee('Dimas Pratama')->assertSee('Siti Rahmawati');

        $this->actingAs($this->dimas)->get('/dashboard')
            ->assertOk()->assertDontSee('Beban Kerja Staff')->assertSee('Tugas Dimas')->assertDontSee('Tugas Siti');
    }

    public function test_navigation_menu_follows_role(): void
    {
        $this->actingAs($this->manager)->get('/tasks')->assertSee('Semua Tugas Tim');
        $this->actingAs($this->dimas)->get('/tasks')->assertSee('Tugas Saya')->assertDontSee('Semua Tugas Tim');
    }
}
