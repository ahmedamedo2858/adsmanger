<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignAttachScreensRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'screen_ids' => ['required', 'array'],
            'screen_ids.*' => ['integer', 'exists:screens,id'],
        ];
    }
}
