<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Illuminate\Foundation\Http\FormRequest;

final class StoreWidgetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3'],
            'parent_id' => ['sometimes', 'integer'],
            /** @example 42 */
            'position' => ['sometimes', 'integer'],
            'internal_note' => ['sometimes', 'string'],
        ];
    }
}
