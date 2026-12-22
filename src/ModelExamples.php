<?php

namespace Hosni\Scramble;

use Dedoc\Scramble\GeneratorConfig;
use Dedoc\Scramble\Scramble;
use Hosni\Scramble\ModelExamples\ModelExamplesTransformer;
use Hosni\Scramble\ModelExamples\Attributes\UseExampleProvider;
use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;
use Hosni\Scramble\ModelExamples\Attributes\WithoutInferredExamples;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use ReflectionClass;

final class ModelExamples
{
    private int $count = 3;

    private ?int $maximumCount = null;

    private bool $inferFactories = false;

    private bool $strict = false;

    /** @var array<class-string<Model>, UseExampleProvider|UseFactoryExamples|false> */
    private array $models = [];

    public static function configure(?GeneratorConfig $api = null): self
    {
        if ($api !== null) {
            foreach ($api->documentTransformers->all() as $transformer) {
                if ($transformer instanceof ModelExamplesTransformer && $transformer->scope === $api) {
                    return $transformer->configuration;
                }
            }

            $configuration = self::makeConfiguration();
            $api->documentTransformers->prepend(new ModelExamplesTransformer($configuration, scope: $api));

            return $configuration;
        }

        app()->singletonIf(self::class, static fn (): self => self::makeConfiguration());
        $configuration = app(self::class);
        foreach (Scramble::getConfigurationsInstance()->all() as $apiConfiguration) {
            $hasDefault = false;
            foreach ($apiConfiguration->documentTransformers->all() as $transformer) {
                if ($transformer instanceof ModelExamplesTransformer && $transformer->scope === null) {
                    $hasDefault = true;
                    break;
                }
            }

            if (! $hasDefault) {
                $apiConfiguration->withDocumentTransformers(new ModelExamplesTransformer($configuration));
            }
        }

        return $configuration;
    }

    public function defaultCount(int $count): self
    {
        $this->count = $this->validateCount($count);
        $this->maximumCount = null;

        return $this;
    }

    public function defaultCountBetween(int $min, int $max): self
    {
        $this->validateCount($min);
        if ($max < $min) {
            throw new InvalidArgumentException('The maximum example count must be at least the minimum.');
        }

        $this->count = $min;
        $this->maximumCount = $max;

        return $this;
    }

    public function inferFromFactories(bool $enabled = true): self
    {
        $this->inferFactories = $enabled;

        return $this;
    }

    public function strict(bool $enabled = true): self
    {
        $this->strict = $enabled;

        return $this;
    }

    /**
     * @param class-string<Model> $model
     * @param class-string<ExampleProvider> $provider
     */
    public function useProvider(string $model, string $provider, ?int $count = null): self
    {
        $this->models[$model] = new UseExampleProvider($provider, $count);

        return $this;
    }

    /** @param class-string<Model> $model */
    public function useFactory(string $model, ?string $state = null, ?int $count = null): self
    {
        $this->models[$model] = new UseFactoryExamples($state, $count);

        return $this;
    }

    /** @param class-string<Model> $model */
    public function exclude(string $model): self
    {
        $this->models[$model] = false;

        return $this;
    }

    /** @internal */
    public function isStrict(): bool
    {
        return $this->strict;
    }

    /** @internal */
    public function infersFactories(): bool
    {
        return $this->inferFactories;
    }

    private static function makeConfiguration(): self
    {
        $configuration = new self;

        if (app()->resolved(self::class) && app(self::class)->infersFactories()) {
            $configuration->inferFromFactories();
        }

        return $configuration;
    }

    /** @internal */
    public function countFor(UseExampleProvider|UseFactoryExamples $source): int
    {
        if ($source->count !== null) {
            return $this->validateCount($source->count);
        }

        return $this->maximumCount === null ? $this->count : random_int($this->count, $this->maximumCount);
    }

    /** @param class-string<Model> $model */
    public function sourceFor(string $model): UseExampleProvider|UseFactoryExamples|null
    {
        $reflection = new ReflectionClass($model);
        if (($this->models[$model] ?? null) === false || $reflection->getAttributes(WithoutInferredExamples::class)) {
            return null;
        }

        if (isset($this->models[$model])) {
            return $this->models[$model];
        }

        $provider = $reflection->getAttributes(UseExampleProvider::class)[0] ?? null;
        $factory = $reflection->getAttributes(UseFactoryExamples::class)[0] ?? null;

        return $provider?->newInstance()
            ?? $factory?->newInstance()
            ?? ($this->inferFactories && is_callable([$model, 'factory']) ? new UseFactoryExamples : null);
    }

    private function validateCount(int $count): int
    {
        if ($count < 1) {
            throw new InvalidArgumentException('The example count must be at least one.');
        }

        return $count;
    }
}
