<?php

namespace Hosni\Scramble\ModelExamples\Attributes;

use Attribute;
use Hosni\Scramble\ModelExamples\ExampleProvider;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class UseExampleProvider
{
    /** @param class-string<ExampleProvider> $provider */
    public function __construct(public string $provider, public ?int $count = null) {}
}
