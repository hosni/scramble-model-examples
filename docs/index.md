---
layout: home
title: OpenAPI examples from Laravel models
description: Generate Scramble OpenAPI examples from Eloquent factories and custom example providers.
hero:
  name: Scramble Model Examples
  text: OpenAPI examples from your Laravel models
  tagline: Fill missing Scramble request and response examples from Eloquent factories or a custom provider. Existing schema examples stay in place.
  actions:
    - theme: brand
      text: Get started
      link: /quick-start
    - theme: alt
      text: View on GitHub
      link: https://github.com/hosni/scramble-model-examples
features:
  - title: Zero-config factories
    details: Laravel discovers the package and uses each model's factory unless you register another source.
  - title: Request and response aware
    details: Hidden Eloquent fields can appear on request schemas and stay out of JSON resource examples.
  - title: Schema-safe enrichment
    details: Generated values fill empty properties only. Existing examples, enums, and min/max constraints keep precedence.
  - title: Custom providers
    details: Return different rows for requests and responses when a factory definition is not enough.
---
