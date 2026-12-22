# Scramble Model Examples

Generate OpenAPI examples in Scramble from Laravel model factories and custom example providers.

This package supplements the schemas Scramble already infers. It fills missing examples on matching scalar properties in form request and JSON resource schemas. Existing OpenAPI examples and schema constraints retain precedence.

## Install

Requires Laravel 12 or 13 and Scramble 0.13.32 or later in the 0.13 series. Laravel 12 requires PHP 8.2 or later, and Laravel 13 requires PHP 8.3 or later. Once the package is available through your Composer repositories, install it in the environment that generates your docs.

```bash
composer require --dev hosni/scramble-model-examples
```

Factory examples need FakerPHP in that environment. A separate CI build stage can generate and copy the OpenAPI file into an image that installs Composer dependencies with `--no-dev`.

## Configure in PHP

Laravel discovers the package service provider, which enables factory examples by default across all Scramble APIs. To customize the shared settings, call the API from your application service provider's `boot()` method.

```php
use App\Models\ApiToken;
use App\Models\Product;
use Hosni\Scramble\ModelExamples;

ModelExamples::configure()
    ->defaultCount(3)
    ->useFactory(Product::class, state: 'forDocumentation')
    ->exclude(ApiToken::class)
    ->strict();
```

`configure()` returns the shared settings for the default API and all registered named APIs. Named APIs registered later inherit the transformer when Scramble copies the default configuration. Pass a generator configuration, for example `ModelExamples::configure(Scramble::configure('panel'))`, to give that API its own settings. To install the transformer only on selected APIs, disable discovery for `hosni/scramble-model-examples` in the app's Composer `extra.laravel.dont-discover` list and configure each selected API explicitly.

Use `->defaultCountBetween(min: 3, max: 5)` to request a random count within an inclusive range. Each export picks one count per model and uses it for both requests and responses. An explicit per-model count takes precedence. A provider or factory can yield fewer distinct examples, and individual fields can have fewer usable values. Use `->defaultCount(3)` when you want a fixed count.

### Model attributes

Put one of these attributes on a model.

```php
use Hosni\Scramble\ModelExamples\Attributes\UseFactoryExamples;

#[UseFactoryExamples(state: 'forDocumentation', count: 2)]
class Product extends Model
{
    use HasFactory;
}
```

`#[UseExampleProvider(ProductExamples::class)]` selects a custom provider. `#[WithoutInferredExamples]` excludes the model, including when it has an explicit registration. Programmatic sources override model attributes. Otherwise, an explicit provider takes precedence over a factory attribute.

### Custom providers

A provider can be registered with `->useProvider(Product::class, ProductExamples::class)` or declared on the model. Laravel's container resolves the provider.

```php
use Hosni\Scramble\ModelExamples\ExampleContext;
use Hosni\Scramble\ModelExamples\ExampleDirection;
use Hosni\Scramble\ModelExamples\ExampleProvider;

final class ProductExamples implements ExampleProvider
{
    public function examples(ExampleContext $context): iterable
    {
        yield [
            'name' => 'Oak desk',
            'slug' => $context->direction === ExampleDirection::Request
                ? 'new-oak-desk'
                : 'oak-desk',
        ];
    }
}
```

Use keys that match the schema properties. The generator takes up to the requested count of distinct rows. It reuses rows for the same model and direction during one export.

### Factory discovery

The package service provider calls `->inferFromFactories()` so an existing model factory is used when no source is configured. Call `->inferFromFactories(false)` to require an explicit factory, provider, or model attribute.

Use a database-free factory definition and named state for documentation. The package reads raw attributes, suppresses expansion of factory-valued attributes, and excludes Eloquent hidden fields from response examples. Hidden fields can supply request examples when the request schema accepts them. PHP inside a factory can still query the database. In particular, avoid `for()`, database lookups, and custom side effects in documentation factories or states. Prefer fixed scalar attributes or a factory sequence for repeatable exports. Use a provider when you need different values for requests and responses.

An example source that throws is logged and skipped by default. Enable `->strict()` to fail the export instead.

### Model resolution

The package uses Scramble's model resolution for JSON resources. For conventional form request names such as `StoreProductRequest` or `UpdateProductRequest`, it checks the model import and namespace. If your resource or form request does not follow a convention, put `#[ExamplesFromModel(Product::class)]` on that class.

This version enriches named request and response schemas. It does not produce whole payload examples, infer examples for query parameters, or add properties to a schema.

## Verify the export

```bash
php artisan scramble:export --stdout
```

Look for `examples` on the matching property in the request or response schema. If you use cached docs, refresh Scramble's document cache after enabling the package.

## Development

```bash
composer install
composer test
```

The integration tests generate an OpenAPI document using Scramble with an empty in-memory SQLite database for model schema inference.

### Preview the demo docs

```bash
vendor/bin/testbench serve --host=127.0.0.1 --port=8000 --tries=1
```

Open [the local Scramble docs](http://127.0.0.1:8000/docs/api) and select `POST /widgets`. The request and response schemas use examples from the same widget factory state as the export tests. The demo needs no migrated tables or seeded records.
