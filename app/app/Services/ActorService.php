<?php

namespace App\Services;

use App\Models\Actors;
use Illuminate\Database\Eloquent\Collection;

class ActorService
{
    public function __construct(private OpenAIService $openAIService)
    {
    }

    public function createActor(string $email, string $description, string $descriptionHash): Actors
    {
        $actorData = $this->openAIService->extractActorData($description);

        $this->validateRequiredFields($actorData);

        return Actors::create([
            'email' => $email,
            'description' => $description,
            'description_hash' => $descriptionHash,
            'first_name' => $actorData['first_name'] ?? null,
            'last_name' => $actorData['last_name'] ?? null,
            'address' => $actorData['address'] ?? null,
            'height' => $actorData['height'] ?? null,
            'weight' => $actorData['weight'] ?? null,
            'gender' => $actorData['gender'] ?? null,
            'age' => $actorData['age'] ?? null,
        ]);
    }

    public function getAllActors(): Collection
    {
        return Actors::orderBy('created_at', 'desc')->get();
    }

    private function validateRequiredFields(array $actorData): void
    {
        if (empty($actorData['first_name']) || empty($actorData['last_name']) || empty($actorData['address'])) {
            throw new \InvalidArgumentException('Please add first name, last name, and address to your description.');
        }
    }
}
