<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_bisa_login(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/user/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_biasa_tidak_bisa_buka_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get('/admin/dashboard')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin/dashboard')->assertOk();
    }

    public function test_user_bisa_buat_ticket(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->post('/tickets', [
                'category_id' => Category::create(['nama' => 'IT Support'])->id,
                'judul' => 'Laptop rusak',
                'deskripsi' => 'Mati total',
                'prioritas' => 'tinggi',
            ])->assertRedirect();
        $this->assertDatabaseHas('tickets', ['judul' => 'Laptop rusak']);
    }

    public function test_api_mengembalikan_list_ticket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cat = Category::create(['nama' => 'IT Support']);
        for ($i = 1; $i <= 3; $i++) {
            Ticket::create([
                'user_id' => $admin->id,
                'category_id' => $cat->id,
                'judul' => 'Tiket ' . $i,
                'deskripsi' => 'Deskripsi ' . $i,
                'prioritas' => 'sedang',
                'status' => 'baru',
            ]);
        }
        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/tickets')
            ->assertOk()
            ->assertJsonStructure(['success', 'message', 'data']);
    }

    public function test_user_tidak_bisa_hapus_ticket_orang_lain(): void
    {
        $cat = Category::create(['nama' => 'IT Support']);
        $userPembuat = User::factory()->create(['role' => 'user']);
        $tiket = Ticket::create([
            'user_id' => $userPembuat->id,
            'category_id' => $cat->id,
            'judul' => 'Tiket orang lain',
            'deskripsi' => 'Punya orang',
            'prioritas' => 'rendah',
            'status' => 'baru',
        ]);
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->delete('/tickets/' . $tiket->id)->assertForbidden();
        $this->assertDatabaseHas('tickets', ['id' => $tiket->id]);
    }
}