<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Hosni\Scramble\ModelExamples\Attributes\ExamplesFromModel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Widget $resource
 */
#[ExamplesFromModel(Widget::class)]
final class WidgetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->resource->name,
        ];
    }
}
