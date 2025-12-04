<?php

namespace App\Http\Requests;

use App\Models\Actors;
use Illuminate\Foundation\Http\FormRequest;

class ActorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:actors,email',
            'description' => [
                'required',
                function ($attribute, $value, $fail) {
                    $descriptionHash = hash('sha256', $value);
                    if (Actors::where('description_hash', $descriptionHash)->exists()) {
                        $fail('This description has already been submitted.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email has already been used for a submission.',
            'description.required' => 'Actor description is required.',
        ];
    }

    public function getDescriptionHash(): string
    {
        return hash('sha256', $this->input('description'));
    }
}
