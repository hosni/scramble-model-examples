<?php

namespace Hosni\Scramble\ModelExamples\Tests\Fixtures;

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $name
 */
#[UseFactory(PlainWidgetFactory::class)]
final class PlainWidget extends Model
{
    use HasFactory;
}
