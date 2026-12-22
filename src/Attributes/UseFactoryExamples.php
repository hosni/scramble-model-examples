<?php

namespace Hosni\Scramble\ModelExamples\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class UseFactoryExamples
{
    public function __construct(public ?string $state = null, public ?int $count = null) {}
}
