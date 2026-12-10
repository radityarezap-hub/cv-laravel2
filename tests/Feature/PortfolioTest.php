<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_shows_login_and_successful_login_opens_role_selection(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Email')
            ->assertSee('Password')
            ->assertSee('Daftar')
            ->assertDontSee('Featured Projects');

        $this->createAccount('user@gmail.com', 'secret');

        $this->post('/', [
            'email' => '  USER@GMAIL.COM ',
            'password' => 'secret',
        ])->assertRedirect(route('role.select'))
            ->assertSessionHas('email', 'user@gmail.com')
            ->assertSessionMissing('role');

        $this->get('/pilih-peran')
            ->assertOk()
            ->assertSee('User')
            ->assertSee('value="admin"', false);

        $this->post('/pilih-peran', ['role' => 'admin'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('role', 'admin');
    }

    public function test_login_rejects_wrong_password_and_non_gmail_email(): void
    {
        $this->createAccount('user@gmail.com', 'correct-password');

        $this->from('/')->post('/', [
            'email' => 'user@gmail.com',
            'password' => 'wrong-password',
        ])->assertRedirect('/')
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('email');

        $this->from('/')->post('/', [
            'email' => 'user@example.com',
            'password' => 'correct-password',
        ])->assertRedirect('/')
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('email');
    }

    public function test_login_is_limited_to_five_attempts_per_email_and_ip_each_minute(): void
    {
        $this->createAccount('user@gmail.com', 'correct-password');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/', [
                'email' => 'user@gmail.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->from('/')->post('/', [
            'email' => 'user@gmail.com',
            'password' => 'wrong-password',
        ])->assertRedirect('/')
            ->assertSessionHasErrors('email', 'Terlalu banyak percobaan masuk. Coba lagi dalam satu menit.');
    }

    public function test_registration_creates_a_hashed_user_account_and_rejects_duplicate_email(): void
    {
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Konfirmasi password')
            ->assertSee('Masuk');

        $this->post('/daftar', [
            'name' => 'Pengguna Baru',
            'email' => '  USER@GMAIL.COM ',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('role.select'))
            ->assertSessionHas('email', 'user@gmail.com');

        $account = User::query()->where('email', 'user@gmail.com')->firstOrFail();
        $this->assertTrue(Hash::check('secret123', $account->password));
        $this->assertNotSame('secret123', $account->password);

        $this->post('/logout');

        $this->from('/daftar')->post('/daftar', [
            'name' => 'Pengguna Non Gmail',
            'email' => 'user@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/daftar')
            ->assertSessionHasErrors('email');

        $this->from('/daftar')->post('/daftar', [
            'name' => 'Duplikat',
            'email' => 'USER@gmail.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/daftar')
            ->assertSessionHasErrors('email');
    }

    public function test_user_role_can_open_portfolio_and_send_contact_message(): void
    {
        $this->createAccount('user@gmail.com', 'secret');

        $this->withSession([
            'email' => 'user@gmail.com',
            'role' => 'user',
        ])->get('/dashboard')
            ->assertOk()
            ->assertSee('Halo, saya Raditya Reza Pratama')
            ->assertSee('Beralih ke Admin')
            ->assertSee('aria-label="Buka menu profil untuk user@gmail.com"', false)
            ->assertDontSee('Pilih Peran');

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
        ])->assertRedirect(url('/dashboard').'#contact')
            ->assertSessionHas('success', 'Terima kasih, Ayu! Pesan Anda telah tersimpan.');

        $this->assertDatabaseHas('pesan_kontak', [
            'nama' => 'Ayu',
            'email' => 'ayu@example.com',
            'pesan' => "Subjek: Pertanyaan\n\nPesan:\nHalo",
        ]);
    }

    public function test_any_account_can_choose_admin_and_role_middleware_uses_session(): void
    {
        $this->createAccount('admin@gmail.com', 'secret');
        $this->createAccount('user@gmail.com', 'secret');

        $this->post('/', [
            'email' => 'admin@gmail.com',
            'password' => 'secret',
        ])->assertRedirect(route('role.select'));

        $this->get('/pilih-peran')
            ->assertOk()
            ->assertSee('value="admin"', false);

        $this->post('/pilih-peran', ['role' => 'admin'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('role', 'admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('admin@gmail.com')
            ->assertSee('Beralih ke User')
            ->assertDontSee('Lihat Dashboard User')
            ->assertDontSee('Pilih Peran');

        $this->get('/admin/skills/create')->assertOk();
        $this->get('/admin/messages')->assertOk();

        $this->post('/admin/skills', [
            'nama_skill' => 'Design',
            'tingkat' => 75,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('skill', ['nama_skill' => 'Design', 'tingkat' => 75]);
        $id = DB::table('skill')->where('nama_skill', 'Design')->value('id');

        $this->put("/admin/skills/{$id}", [
            'nama_skill' => 'Graphic Design',
            'tingkat' => 80,
        ])->assertRedirect(route('admin.dashboard'));

        $this->delete("/admin/skills/{$id}")
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseMissing('skill', ['id' => $id]);

        $this->withSession(['email' => 'user@gmail.com', 'role' => 'admin'])
            ->get('/admin')
            ->assertOk();

        $this->withSession(['email' => 'admin@gmail.com', 'role' => 'user'])
            ->get('/admin')
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_edit_profile_education_experience_and_projects(): void
    {
        $this->createAccount('admin@gmail.com', 'secret');
        $content = config('portfolio');
        $content['profile']['name'] = 'Nama Baru';
        $content['education'][0]['institusi'] = 'Institusi Baru';
        $content['experience'][0]['posisi'] = 'Posisi Baru';
        $content['projects'][0]['judul'] = 'Proyek Baru';

        $this->withSession(['email' => 'admin@gmail.com', 'role' => 'admin'])
            ->get('/admin/content')
            ->assertOk()
            ->assertSee('Edit Isi Dashboard User');

        $this->put('/admin/content', $content)
            ->assertRedirect(route('admin.content.edit'))
            ->assertSessionHas('success');

        $this->post('/pilih-peran', ['role' => 'user'])
            ->assertRedirect(route('dashboard'));

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Halo, saya Nama Baru')
            ->assertSee('Institusi Baru')
            ->assertSee('Posisi Baru')
            ->assertSee('Proyek Baru');
    }

    public function test_profile_menu_switches_roles_and_redirects_to_the_selected_dashboard(): void
    {
        $this->createAccount('user@gmail.com', 'secret');

        $this->withSession(['email' => 'user@gmail.com', 'role' => 'user'])
            ->post('/pilih-peran', ['role' => 'admin'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('role', 'admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Beralih ke User');

        $this->post('/pilih-peran', ['role' => 'user'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('role', 'user');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Beralih ke Admin');
    }

    public function test_role_middleware_redirects_to_login_or_role_selection(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));

        $this->createAccount('user@gmail.com', 'secret');

        $this->withSession(['email' => 'user@gmail.com'])
            ->get('/dashboard')
            ->assertRedirect(route('role.select'));

        $this->withSession(['email' => 'user@gmail.com', 'role' => 'user'])
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }

    public function test_logout_clears_session_and_returns_to_login(): void
    {
        $this->createAccount('user@gmail.com', 'secret');

        $this->withSession(['email' => 'user@gmail.com', 'role' => 'user'])
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionMissing('email')
            ->assertSessionMissing('role');

        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_database_seeder_creates_hashed_accounts_and_default_content(): void
    {
        config([
            'seeding.account_1_name' => 'Sample Account One',
            'seeding.account_1_email' => 'sample-one@gmail.com',
            'seeding.account_1_password' => 'Account-One-2026',
            'seeding.account_2_name' => 'Sample Account Two',
            'seeding.account_2_email' => 'sample-two@gmail.com',
            'seeding.account_2_password' => 'Account-Two-2026',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $accountOne = User::query()->where('email', 'sample-one@gmail.com')->firstOrFail();
        $accountTwo = User::query()->where('email', 'sample-two@gmail.com')->firstOrFail();

        $this->assertTrue(Hash::check('Account-One-2026', $accountOne->password));
        $this->assertTrue(Hash::check('Account-Two-2026', $accountTwo->password));
        $this->assertSame(2, User::query()->count());
        $this->assertDatabaseHas('portfolio_content', ['key' => 'projects']);
    }

    private function createAccount(string $email, string $password): User
    {
        return User::query()->create([
            'name' => ucfirst(strstr($email, '@', true)),
            'email' => $email,
            'password' => Hash::make($password),
        ]);
    }
}
