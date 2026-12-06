<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_landing_page_renders_the_catalogue(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Profilo Cognitivo Integrato');
        $response->assertSee('Corso: Neuropsicologia Clinica Avanzata');
        $response->assertSee('1.250,00 €');
        $response->assertSee('Tutti');
        $response->assertSee('Contatti');
    }
}
