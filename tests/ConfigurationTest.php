<?php

namespace Hosni\Scramble\ModelExamples\Tests;

use Hosni\Scramble\ModelExamples\Attributes\UseExampleProvider;
use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;
use Hosni\Scramble\ModelExamples\Attributes\WithoutInferredExamples;
use Hosni\Scramble\ModelExamples;
use Hosni\Scramble\ModelExamples\Tests\Fixtures\WidgetExamples;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class ConfigurationTest extends TestCase
{
    public function test_count_range_respects_fixed_counts(): void
    {
        $examples = (new ModelExamples)->defaultCountBetween(min: 3, max: 5);

        self::assertContains($examples->countFor(new UseFactoryExamples), [3, 4, 5]);
        self::assertSame(2, $examples->countFor(new UseFactoryExamples(count: 2)));
        self::assertSame(1, $examples->defaultCount(1)->countFor(new UseFactoryExamples));
    }

    #[TestWith([0, 5])]
    #[TestWith([5, 3])]
    public function test_count_range_rejects_invalid_bounds(int $min, int $max): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new ModelExamples)->defaultCountBetween($min, $max);
    }

    public function test_undeclared_models_use_factories_only_when_discovery_is_enabled(): void
    {
        $examples = new ModelExamples;

        self::assertNull($examples->sourceFor(UndeclaredModel::class));
        self::assertInstanceOf(UseFactoryExamples::class, $examples->inferFromFactories()->sourceFor(UndeclaredModel::class));
        self::assertNull($examples->inferFromFactories(false)->sourceFor(UndeclaredModel::class));
    }

    public function test_provider_attributes_select_a_provider_and_count(): void
    {
        $examples = new ModelExamples;
        $source = $examples->sourceFor(ModelWithProvider::class);

        self::assertInstanceOf(UseExampleProvider::class, $source);
        self::assertSame(WidgetExamples::class, $source->provider);
        self::assertSame(2, $examples->countFor($source));
        self::assertSame(3, $examples->countFor(new UseFactoryExamples));
    }

    public function test_model_exclusion_takes_precedence_over_programmatic_registration(): void
    {
        $examples = (new ModelExamples)->useFactory(ExcludedModel::class);

        self::assertNull($examples->sourceFor(ExcludedModel::class));
    }
}

final class UndeclaredModel extends Model
{
    use HasFactory;
}

#[UseExampleProvider(WidgetExamples::class, count: 2)]
final class ModelWithProvider extends Model {}

#[WithoutInferredExamples]
final class ExcludedModel extends Model {}
