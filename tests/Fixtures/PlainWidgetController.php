<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

final class PlainWidgetController
{
    public function store(StorePlainWidgetRequest $request): PlainWidgetResource
    {
        return PlainWidgetResource::make($request->validated());
    }
}
