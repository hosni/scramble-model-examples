<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Hosni\Scramble\ModelExamples\ExampleContext;
use Hosni\Scramble\ModelExamples\ExampleDirection;
use Hosni\Scramble\ModelExamples\ExampleProvider;

final class WidgetExamples implements ExampleProvider
{
    public function examples(ExampleContext $context): iterable
    {
        yield ['name' => 'x'];
        yield ['name' => $context->direction === ExampleDirection::Request ? 'New widget' : 'Stored widget'];
    }
}
