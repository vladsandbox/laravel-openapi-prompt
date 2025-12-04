<?php

namespace Tests\Unit;

use App\Services\ActorService;
use App\Services\OpenAIService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_actor(): void
    {
        $openAIService = $this->createMock(OpenAIService::class);
        $openAIService->method('extractActorData')->willReturn([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address' => '123 Main St',
        ]);

        $actorService = new ActorService($openAIService);
        $actor = $actorService->createActor('test@example.com', 'description', 'hash');

        $this->assertEquals('test@example.com', $actor->email);
        $this->assertEquals('John', $actor->first_name);
    }
}
