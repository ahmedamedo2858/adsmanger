<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlayerHeartbeatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'screen_id' => ['required', 'exists:screens,id'],
            'token' => ['required', 'string'],
            'meta' => ['nullable', 'array'],
        ];
    }
}
