---
title: Quick start
description: Generate Scramble OpenAPI examples from a Laravel model factory with the default package configuration.
---

# Quick start

After [installation](./installation.md), a conventional Laravel model with a factory is enough.

```php
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
}
```

```php
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => 'Oak desk',
            'slug' => 'oak-desk',
            'price' => 120,
        ];
    }
}
```

Export the OpenAPI document:

```bash
php artisan scramble:export --stdout
```

Matching scalar properties on `StoreProductRequest`, `UpdateProductRequest`, and `ProductResource` receive `examples` from the factory.

## Customize the shared settings

Call the configuration API from your application service provider's `boot()` method when you need a documentation state, a different count, or an exclusion.

```php
use App\Models\ApiToken;
use App\Models\Product;
use Hosni\Scramble\ModelExamples;

public function boot(): void
{
    ModelExamples::configure()
        ->defaultCount(3)
        ->useFactory(Product::class, state: 'forDocumentation')
        ->exclude(ApiToken::class)
        ->strict();
}
```

`configure()` returns the shared settings for the default API and every registered named API.

## Next steps

- [Factories](./factories.md) for documentation states and hidden fields
- [Custom providers](./providers.md) when requests and responses need different values
- [Attributes](./attributes.md) to declare a source on the model
- [Verification](./verification.md) to inspect the exported document
