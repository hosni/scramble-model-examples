<?php

namespace Hosni\Scramble\ModelExamples;

use Dedoc\Scramble\Infer;
use Dedoc\Scramble\Infer\Reflector\ClassReflector;
use Dedoc\Scramble\Infer\Services\FileNameResolver;
use Dedoc\Scramble\Support\Helpers\JsonResourceHelper;
use Dedoc\Scramble\Support\Type\ObjectType;
use Hosni\Scramble\ModelExamples\Attributes\ExamplesFromModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Resources\Json\JsonResource;
use ReflectionClass;

final readonly class ResolveSchemaModel
{
    public function __construct(private Infer $infer) {}

    /** @return array{class-string<Model>, ExampleDirection}|null */
    public function resolve(string $class): ?array
    {
        if (is_subclass_of($class, FormRequest::class)) {
            $direction = ExampleDirection::Request;
        } elseif (is_subclass_of($class, JsonResource::class)) {
            $direction = ExampleDirection::Response;
        } else {
            return null;
        }

        $attribute = (new ReflectionClass($class))->getAttributes(ExamplesFromModel::class)[0] ?? null;
        $model = $attribute?->newInstance()->model ?? match ($direction) {
            ExampleDirection::Request => $this->fromRequest($class),
            ExampleDirection::Response => $this->fromResource($class),
        };

        return $model && is_subclass_of($model, Model::class) ? [$model, $direction] : null;
    }

    private function fromResource(string $class): ?string
    {
        $type = JsonResourceHelper::modelType($this->infer->analyzeClass($class));

        return $type instanceof ObjectType ? $type->name : null;
    }

    private function fromRequest(string $class): ?string
    {
        if (! preg_match('/^(?:Store|Create|Update|Patch)(.+)Request$/', class_basename($class), $matches)) {
            return null;
        }

        $resolve = new FileNameResolver(ClassReflector::make($class)->getNameContext());
        $model = $resolve($matches[1]);
        if (is_subclass_of($model, Model::class)) {
            return $model;
        }

        $sibling = substr($class, 0, (int) strrpos($class, '\\') + 1) . $matches[1];
        if (is_subclass_of($sibling, Model::class)) {
            return $sibling;
        }

        $namespace = strstr($class, '\\Http\\Requests\\', true);

        return $namespace === false ? null : $namespace . '\\Models\\' . $matches[1];
    }
}
