---
title: Development
description: Run the Scramble Model Examples test suite, Workbench demo, and VitePress documentation site.
---

# Development

```bash
composer install
composer test
```

The integration tests generate an OpenAPI document with Scramble and an empty in-memory SQLite database for model schema inference.

## Preview the demo docs

```bash
vendor/bin/testbench serve --host=127.0.0.1 --port=8000 --tries=1
```

Open [http://127.0.0.1:8000/docs/api](http://127.0.0.1:8000/docs/api).

## Preview this documentation site

```bash
npm install
npm run docs:dev
```

Build the static site with:

```bash
npm run docs:build
```

GitHub Pages publishes the production build to [https://hosni.github.io/scramble-model-examples/](https://hosni.github.io/scramble-model-examples/).
