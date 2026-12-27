# Security Policy

Supported version: v0.1.0, the initial public release.

Variant text and test keys are echoed into HTML unescaped, so markup in copy or model output renders in the page. Mock copy is servable to real visitors when the key variable is absent. The conversion endpoint has no authentication or rate limit, assignment is session based, rendering writes to the database with no failure fallback, and test status is never enforced. Do not expose this sketch to real traffic until escaping, approval, stable assignment, lifecycle enforcement, and endpoint protection are built. Report security concerns privately through https://muhammadrauf.com/ai-solutions/ with fixture based reproduction details only.
