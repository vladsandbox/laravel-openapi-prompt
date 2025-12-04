<?php

return [
    'api_key' => env('OPENAI_API_KEY'),

    'model' => env('OPENAI_MODEL', 'gpt-4.1-mini'),

    'prompts' => [
        'actor_prompt' => 'You are a helpful assistant that extracts structured information from text. Extract the following fields from the provided actor description: First Name, Last Name, Address, Height, Weight, Gender, Age. Return the data as JSON with keys: first_name, last_name, address, height, weight, gender, age. If a field is not found, return null for that field.',
    ],
];
