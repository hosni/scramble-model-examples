---
title: Limitations
description: Current Scramble Model Examples limits for query parameters, whole payloads, and schema shape.
---

# Limitations

This version enriches named request and response schemas. It fills missing examples on matching scalar properties.

It does **not**:

- produce whole payload examples
- infer examples for query parameters
- add properties to a schema
- document schemas that are not form requests or JSON resources

Generated values never override an existing OpenAPI example. They also never violate the property type, enum, `const`, or min/max constraints Scramble already inferred.

Factory PHP can still reach the database. Keep documentation factories free of queries if the export must run without application data.
