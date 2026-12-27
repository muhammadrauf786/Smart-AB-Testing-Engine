# Smart A/B Testing Engine: Laravel Headline Sketch

A Laravel sketch that wraps a headline in a Blade directive, queues a model-generated Variant B, splits visitors by session coin flip, and counts one conversion per session.

Write-up with honest limits: https://muhammadrauf.com/smart-ab-testing-engine-laravel-blade-headlines/

## Honest scope first

This is a provider, a model, a job, and a tracking controller, not an experimentation engine. Do not run it on real traffic until approval, assignment, escaping, lifecycle, and statistics below are built.

- Statistical significance and auto-selecting the winner are promised in the requirements. Neither exists. There are four counters, no rates, no uncertainty, no sample size planning, no dashboard, and no winner logic.
- Status is written once as running and never read. There is no draft, pause, schedule, or completed state, and render plus tracking ignore status completely.
- Mock mode is dangerous: when the key variable is absent, mock text announcing itself becomes the real Variant B served to half of visitors. An empty key does not select mock mode and fails in the job instead.
- Variant B is model output saved and shown with no approval, edit, regenerate, length check, brand check, or prohibited-claims guard. The prompt has no audience, offer, product facts, or tone.
- Variant text and the test key are echoed into HTML unescaped. Markup in copy or model output renders as markup, and quotes can break the data attribute.
- Assignment is a session coin flip. Sessions expire and people switch devices, so the same person can land in both arms. Views increment once at assignment, not per impression. There is no deterministic hashing, allocation setting, ramp, targeting, holdout, or mutual exclusion.
- While Variant B generates, visitors see Variant A with no bucket and no view count, contaminating early exposure. The is_generating flag has no atomic claim, retry, backoff, or stale recovery, so races double-dispatch and a dead worker can freeze a test forever.
- Rendering writes to the database: firstOrCreate on every render, Variant A frozen at first creation, key reuse silently shares one test across pages and locales, and database or queue failure breaks the page instead of falling back to the control.
- Conversion tracking counts once per session per test, forever. No event names, values, revenue, order deduplication, or repeat purchases. No bucket in session means the conversion is silently ignored. The route sits in web middleware with no JavaScript snippet, authentication, or rate limit provided.
- Configuration is read directly from the environment in the job and the model name is hardcoded to an older model with no timeout or cost control.
- It is not a package and the shell is missing: composer declares a project with no discovery metadata, the Blade provider is registered nowhere, and there is no artisan, bootstrap, configuration, environment example, base controller, migration, queue table, view, factory, lockfile, or tests.

## What is in the code

- Blade directive that renders Variant A or B inside a span with data attributes.
- Queued job that generates Variant B with an AIDA prompt, or mock text when the key is absent.
- Test model with key, variants, generating flag, view and conversion counters, and status.
- Tracking controller that increments one conversion per session.
- Web routes and a requirements document.

## Installation

The committed code cannot assemble until the missing Laravel shell, provider registration, migrations, queue tables, and configuration are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Smart-AB-Testing-Engine.git
cd Smart-AB-Testing-Engine
composer install
```

Keep it local until mock copy cannot reach visitors, output is escaped, assignment is stable, and a test can be paused.

## Configuration

Environment variable names referenced by the code and setup text:

- `OPENAI_API_KEY`
- `QUEUE_CONNECTION`

No environment example, config file, or boot time validation is committed. Mock mode is selected only when the key variable is absent, and mock output is servable to visitors, which must be fixed before any real use. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add tests covering duplicate first visitors, stuck generating flag recovery, worker failure, mock key absence, markup in copy, stable assignment across sessions, session loss before conversion, repeat purchases, revenue events, and a paused test receiving traffic.

Dependencies, Laravel, database, queue worker, and model generation were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell and registration: artisan, bootstrap, configuration, environment example, migrations with a unique key, queue tables, views, lockfile, provider registration or real package discovery.
2. Pre-generate Variant B with a real brief, require human approval and editing, and make mock output unservable.
3. Assign deterministically from a stable visitor identifier with allocation, ramping, targeting, holdouts, and exposure logging.
4. Escape all output, guard rendering with a control fallback, and cache test definitions off the request path.
5. Track named events with values and order-level deduplication, with bot filtering and rate limits.
6. Add the lifecycle with status actually enforced, then honest statistics: rates with uncertainty, sample size planning, and guardrail metrics.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture headlines only in issues and tests, never real customer data or keys.

## License

MIT, see [LICENSE](LICENSE).
