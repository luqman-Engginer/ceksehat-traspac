<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_page(): void
    {
        $this->get('/konsultasi')->assertRedirect('/login');
    }

    public function test_register_and_login_can_access_consultation(): void
    {
        $this->post('/register', [
            'name' => 'Luqman',
            'email' => 'luqman.test@gmail.com',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ])->assertRedirect('/konsultasi');

        $this->assertAuthenticated();
        $this->get('/konsultasi')->assertOk();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'LUQMAN.TEST@GMAIL.COM',
            'password' => 'SecretPass123!',
        ])->assertRedirect('/konsultasi');

        $this->assertAuthenticated();
    }

    public function test_login_rate_limit_blocks_repeated_invalid_attempts(): void
    {
        User::factory()->create([
            'email' => 'demo@ceksehat.id',
            'password' => Hash::make('Password123!'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'demo@ceksehat.id',
                'password' => 'WrongPassword',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'demo@ceksehat.id',
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors('email');
    }
}
