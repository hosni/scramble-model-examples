<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PlainWidget> */
final class PlainWidgetFactory extends Factory
{
    protected $model = PlainWidget::class;

    public function definition(): array
    {
        return [
            'name' => 'Plain widget',
        ];
    }
}
