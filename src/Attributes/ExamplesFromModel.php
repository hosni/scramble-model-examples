<?php

namespace Hosni\Scramble\ModelExamples\Attributes;

use Attribute;
use Illuminate\Database\Eloquent\Model;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class ExamplesFromModel
{
    /** @param class-string<Model> $model */
    public function __construct(public string $model) {}
}
