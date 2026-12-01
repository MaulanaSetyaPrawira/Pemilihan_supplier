<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_dengan_pesan_sesi_berakhir(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
        $response->assertSessionHas('warning', 'Sesi berakhir, silakan masuk lagi.');
    }

    public function test_user_dapat_login_dan_logout(): void
    {
        $user = User::create([
            'name' => 'Pemilik Rumah Cue',
            'email' => 'pemilik@rumahcue.id',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
        ]);

        $response = $this->post('/login', [
            'email' => 'pemilik@rumahcue.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        User::create([
            'name' => 'Admin Pengadaan',
            'email' => 'admin@rumahcue.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@rumahcue.id',
            'password' => 'salah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_dapat_ganti_password(): void
    {
        $user = User::create([
            'name' => 'Admin Pengadaan',
            'email' => 'admin@rumahcue.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->post('/ganti-password', [
            'current_password' => 'password123',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertTrue(Hash::check('baru12345', $user->fresh()->password));
    }
}
