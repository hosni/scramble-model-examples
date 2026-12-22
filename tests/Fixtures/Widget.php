<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $name
 */
#[UseFactory(WidgetFactory::class)]
#[UseFactoryExamples(state: 'forDocumentation', count: 2)]
final class Widget extends Model
{
    use HasFactory;

    protected $hidden = ['internal_note'];
}
