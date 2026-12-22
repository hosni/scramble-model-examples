<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Widget> */
final class WidgetFactory extends Factory
{
    protected $model = Widget::class;

    public function definition(): array
    {
        return [
            'name' => 'Default',
            'internal_note' => 'Private factory value',
            'parent_id' => Widget::factory(),
            'position' => 1,
        ];
    }

    public function forDocumentation(): static
    {
        return $this->sequence(
            [
                'name' => 'Oak widget',
                'internal_note' => 'Oak widget internal note',
            ],
            [
                'name' => 'Pine widget',
                'internal_note' => 'Pine widget internal note',
            ],
        );
    }
}
