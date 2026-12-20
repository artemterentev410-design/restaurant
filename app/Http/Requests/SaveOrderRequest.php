<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SaveOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'dish_ids' => ['required', 'array', 'min:1'],
            'dish_ids.*' => ['required', 'integer', 'distinct', 'exists:dishes,id'],
        ];
    }
}