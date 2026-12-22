<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Illuminate\Foundation\Http\FormRequest;

final class StorePlainWidgetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
        ];
    }
}
