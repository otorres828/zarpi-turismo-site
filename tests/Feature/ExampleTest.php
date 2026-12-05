<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutVite();
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['destinos' => [], 'agencias' => []])]);
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
