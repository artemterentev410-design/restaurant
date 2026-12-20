<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ImportWorkbookRequest extends FormRequest
{
    public function rules(): array
    {
        return ['workbook' => ['required', 'file', 'mimes:xlsx', 'max:2048']];
    }
}
