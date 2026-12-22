<?php

namespace Hosni\Scramble\ModelExamples;

use Illuminate\Database\Eloquent\Model;

final readonly class ExampleContext
{
    /** @param class-string<Model> $model */
    public function __construct(
        public string $model,
        public int $count,
        public ExampleDirection $direction,
    ) {}
}
