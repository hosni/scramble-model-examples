<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

final class WidgetController
{
    public function store(StoreWidgetRequest $request): WidgetResource
    {
        return WidgetResource::make($request->validated());
    }
}
