# Scramble Model Examples

Generate OpenAPI examples in Scramble from Laravel model factories and custom example providers.

Documentation: [https://hosni.github.io/scramble-model-examples/](https://hosni.github.io/scramble-model-examples/)

This package supplements the schemas Scramble already infers. It fills missing examples on matching scalar properties in form request and JSON resource schemas. Existing OpenAPI examples and schema constraints retain precedence.

## Install

```bash
composer require --dev hosni/scramble-model-examples
```

Requires PHP 8.2+, Laravel 12 or 13, and Scramble 0.13.32 or later in the 0.13 series. Factory examples need FakerPHP in the environment that generates docs.

Laravel discovers the package service provider, which enables factory examples by default across all Scramble APIs.

## Configure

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

See the [documentation](https://hosni.github.io/scramble-model-examples/) for factories, custom providers, attributes, and model resolution.

## Verify the export

```bash
php artisan scramble:export --stdout
```

Look for `examples` on the matching property in the request or response schema.

## Development

```bash
composer install
composer test
npm install
npm run docs:dev
```

## License

Released under the [MIT License](LICENSE).
