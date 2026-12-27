<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
    }
}
