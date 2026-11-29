<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_filters_projects_and_lists_database_skills(): void
    {
        DB::table('skill')->insert([
            'nama_skill' => 'Illustration',
            'tingkat' => 90,
        ]);

        $response = $this->get('/?search=Kreatica&kategori=Animation');

        $response->assertOk()
            ->assertSee('Halo, saya Raditya Reza Pratama')
            ->assertSee('Kreatica')
            ->assertSee('Illustration')
            ->assertDontSee('Jaka Berek Visual Novel Game');
    }

    public function test_contact_form_validates_and_persists_messages(): void
    {
        $this->post('/contact', [
            'nama' => 'Ayu',
            'email' => 'invalid',
            'subjek' => 'Pertanyaan',
            'pesan' => 'Halo',
        ])->assertSessionHasErrors('email');

        $this->post('/contact', [
            'nama' => 'Ayu',
            'email' => 'ayu@example.com',
            'subjek' => 'Pertanyaan',
            'pesan' => 'Halo',
        ])->assertRedirect(url('/').'#contact')
            ->assertSessionHas('success', 'Terima kasih, Ayu! Pesan Anda telah tersimpan.');

        $this->assertDatabaseHas('pesan_kontak', [
            'nama' => 'Ayu',
            'email' => 'ayu@example.com',
            'pesan' => "Subjek: Pertanyaan\n\nPesan:\nHalo",
        ]);
    }

    public function test_admin_login_protects_dashboard_and_skill_crud_works(): void
    {
        DB::table('admin')->insert([
            'username' => 'admin',
            'password' => Hash::make('secret'),
        ]);

        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'secret',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin.username', 'admin');

        $this->get('/admin/skills/create')->assertOk();
        $this->get('/admin/messages')->assertOk();

        $this->post('/admin/skills', [
            'nama_skill' => 'Design',
            'tingkat' => 75,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('skill', [
            'nama_skill' => 'Design',
            'tingkat' => 75,
        ]);

        $id = DB::table('skill')->where('nama_skill', 'Design')->value('id');

        $this->put("/admin/skills/{$id}", [
            'nama_skill' => 'Graphic Design',
            'tingkat' => 80,
        ])->assertRedirect(route('admin.dashboard'));

        $this->delete("/admin/skills/{$id}")
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseMissing('skill', ['id' => $id]);
    }

    public function test_legacy_plain_text_admin_password_still_works(): void
    {
        DB::table('admin')->insert([
            'username' => 'legacy-admin',
            'password' => 'legacy-secret',
        ]);

        $this->post('/admin/login', [
            'username' => 'legacy-admin',
            'password' => 'legacy-secret',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin.username', 'legacy-admin');
    }
}
