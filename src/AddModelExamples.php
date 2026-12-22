<?php

namespace Hosni\Scramble\ModelExamples;

use BackedEnum;
use Dedoc\Scramble\OpenApiContext;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Types\NumberType;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\Generator\Types\Type;
use Hosni\Scramble\ModelExamples;
use Hosni\Scramble\ModelExamples\Attributes\UseExampleProvider;
use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;
use Illuminate\Contracts\Container\Container;
use Illuminate\Database\Eloquent\Factories\Factory;
use Psr\Log\LoggerInterface;
use ReflectionMethod;
use RuntimeException;
use Throwable;

final readonly class AddModelExamples
{
    public function __construct(
        private ResolveSchemaModel $models,
        private Container $container,
        private LoggerInterface $logger,
    ) {}

    public function handle(OpenApi $document, OpenApiContext $context, ModelExamples $configuration): void
    {
        $classes = [];
        foreach ($context->references->schemas->items as $class => $references) {
            $classes[$references[0]->fullName] = $class;
        }

        $examples = [];
        $counts = [];
        foreach ($document->components->schemas as $name => $schema) {
            if (! $schema instanceof Schema || ! $schema->type instanceof ObjectType) {
                continue;
            }

            $resolved = $this->models->resolve($classes[$name] ?? $name);
            if ($resolved === null) {
                continue;
            }

            [$model, $direction] = $resolved;
            $source = $configuration->sourceFor($model);
            if ($source === null) {
                continue;
            }

            $rows = $examples[$model][$direction->name] ??= $this->collect(
                $configuration,
                $source,
                new ExampleContext($model, $counts[$model] ??= $configuration->countFor($source), $direction),
            );

            $this->addProperties($schema->type, $rows);
        }
    }

    /** @return list<array<string, mixed>> */
    private function collect(ModelExamples $configuration, UseExampleProvider|UseFactoryExamples $source, ExampleContext $context): array
    {
        try {
            $values = $source instanceof UseExampleProvider
                ? $this->container->make($source->provider)->examples($context)
                : $this->fromFactory($source, $context);

            $rows = [];
            foreach ($values as $row) {
                if ($row && ! in_array($row, $rows, true)) {
                    $rows[] = $row;
                }
                if (count($rows) === $context->count) {
                    break;
                }
            }

            return $rows;
        } catch (Throwable $exception) {
            $message = "Could not generate Scramble model examples for {$context->model} ({$context->direction->name}).";
            if ($configuration->isStrict()) {
                throw new RuntimeException($message, previous: $exception);
            }

            $this->logger->warning($message, ['error_type' => $exception::class]);

            return [];
        }
    }

    /** @return list<array<string, mixed>> */
    private function fromFactory(UseFactoryExamples $source, ExampleContext $context): array
    {
        $model = $context->model;
        if (! is_callable([$model, 'factory'])) {
            throw new RuntimeException("{$model} does not define a factory.");
        }

        $factory = $model::factory();
        if ($source->state !== null) {
            if (! method_exists($factory, $source->state)
                || (new ReflectionMethod($factory, $source->state))->getDeclaringClass()->getName() === Factory::class) {
                throw new RuntimeException("Factory state {$source->state} is unavailable.");
            }
            $factory = $factory->{$source->state}();
        }

        if (! $factory instanceof Factory) {
            throw new RuntimeException("The factory for {$model} must be an Eloquent factory.");
        }

        $hidden = $context->direction === ExampleDirection::Response
            ? array_flip((new $model)->getHidden())
            : [];

        return array_map(
            static fn (array $row): array => array_diff_key($row, $hidden),
            $factory->withoutParents()->count($context->count)->raw(),
        );
    }

    /** @param list<array<string, mixed>> $rows */
    private function addProperties(ObjectType $schema, array $rows): void
    {
        foreach ($schema->properties as $name => $property) {
            if (! $property || data_get($property->toArray(), 'examples')) {
                continue;
            }

            $examples = [];
            foreach (array_column($rows, $name) as $value) {
                $value = $value instanceof BackedEnum ? $value->value : $value;
                if (! in_array($value, $examples, true) && $this->accepts($property, $value)) {
                    $examples[] = $value;
                }
            }

            if ($examples) {
                $property->examples($examples);
            }
        }
    }

    private function accepts(Type $property, mixed $value): bool
    {
        $schema = $property->toArray();
        if ((isset($schema['enum']) && ! in_array($value, $schema['enum'], true))
            || (array_key_exists('const', $schema) && $value !== $schema['const'])) {
            return false;
        }

        if ($property instanceof StringType && is_string($value)) {
            $length = mb_strlen($value);

            return $length >= ($property->min ?? 0) && $length <= ($property->max ?? INF);
        }

        if ($property instanceof NumberType && (is_int($value) || is_float($value))) {
            return ($property->type !== 'integer' || is_int($value))
                && is_finite($value) && $value >= ($property->min ?? -INF) && $value <= ($property->max ?? INF);
        }

        return $property->type === 'boolean' && is_bool($value);
    }
}
