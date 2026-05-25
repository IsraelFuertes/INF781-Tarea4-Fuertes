<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactProtectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TEST:
     * El honeypot debe bloquear bots
     */
    public function test_honeypot_blocks_bots(): void
    {
        $response = $this->post('/contact', [

            'name' => 'Bot User',

            'email' => 'bot@test.com',

            'message' => 'Mensaje automático sospechoso',

            'website' => 'spam-link',

            'nickname' => '',

            'form_loaded_at' => time() - 5,

        ]);

        $response->assertSessionHasErrors('bot');
    }

    /**
     * TEST:
     * El time-trap debe detectar envíos rápidos
     */
    public function test_time_trap_blocks_fast_submission(): void
    {
        $response = $this->post('/contact', [

            'name' => 'Fast Bot',

            'email' => 'fast@test.com',

            'message' => 'Mensaje enviado demasiado rápido',

            'website' => '',

            'nickname' => '',

            'form_loaded_at' => time(),

        ]);

        $response->assertSessionHasErrors('bot');
    }

    /**
     * TEST:
     * El formulario válido debe guardarse
     */
    public function test_valid_contact_form_is_saved(): void
    {
        $response = $this->post('/contact', [

            'name' => 'Israel',

            'email' => 'israel@test.com',

            'message' => 'Este es un mensaje válido de prueba.',

            'website' => '',

            'nickname' => '',

            'form_loaded_at' => time() - 5,

        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contacts', [

            'email' => 'israel@test.com',

        ]);
    }
}