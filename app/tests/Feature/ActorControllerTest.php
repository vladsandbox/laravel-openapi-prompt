<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_works(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_submissions_page_works(): void
    {
        $response = $this->get('/submissions');
        $response->assertStatus(200);
    }
}
