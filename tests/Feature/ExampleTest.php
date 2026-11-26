<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_redirects_to_the_french_homepage(): void
    {
        $this->get('/')->assertRedirect('/fr');
        $this->get('/fr')->assertOk();
    }
}
