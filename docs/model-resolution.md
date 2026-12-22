---
title: Model resolution
description: How Scramble Model Examples maps form requests and JSON resources to Eloquent models.
---

# Model resolution

The package enriches named request and response schemas. It first decides which Eloquent model a schema belongs to, then loads examples for that model.

## JSON resources

Scramble's JSON resource model resolution is used. A resource that wraps `Product` maps to `Product`.

If Scramble cannot infer the model, add [`#[ExamplesFromModel]`](./attributes.md#examplesfrommodel).

## Form requests

Conventional class names are recognized:

- `StoreProductRequest`
- `CreateProductRequest`
- `UpdateProductRequest`
- `PatchProductRequest`

The package then looks for `Product` in this order:

1. An imported or namespaced `Product` class
2. A sibling class next to the form request
3. `App\Models\Product` when the request lives under `App\Http\Requests`

If none of those resolve to an Eloquent model, add `#[ExamplesFromModel(Product::class)]` on the form request.

## What is not resolved

Schemas that are not form requests or JSON resources are left unchanged. Inline controller arrays, query parameters, and unnamed payload objects do not receive factory examples in this version.
