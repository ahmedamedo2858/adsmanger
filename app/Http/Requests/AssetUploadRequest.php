<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssetUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'type' => ['required', 'in:image,video'],
            'file' => ['required', 'file'],
            'duration_seconds' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
        ];
    }
}
