<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_sends_visitors_to_the_business_panel(): void
    {
        $this->get('/')->assertRedirect('/negocio');
    }
}
