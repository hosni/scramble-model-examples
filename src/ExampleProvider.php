<?php

namespace Hosni\Scramble\ModelExamples;

interface ExampleProvider
{
    /** @return iterable<array<string, mixed>> */
    public function examples(ExampleContext $context): iterable;
}
