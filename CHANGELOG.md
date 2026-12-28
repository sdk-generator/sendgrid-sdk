# Changelog

## [0.6.0] — 2026-12-28

- **Breaking change.** Regenerate [all 391 operations](docs/OPERATIONS.md#operation-index) with SDK Generator 6.0.0. This release requires SDK Runtime 5, SDK Client 0.2 and Typed Array 2.
- Replace the previous configuration with `SDKRuntime\Connector` and import resources from `SendGridSDK\Api`. See the [quick start](README.md#quick-start) and [upgrade notes](README.md#upgrading-from-050).
- Update [DTO imports](docs/OPERATIONS.md#dto-imports). Named types follow the schema and inline types follow the route.
- Use `McContactsStatus` for `ContactExport::$status`. The wire values are unchanged.

## [0.5.0] — 2026-12-11

Regenerated with `sdk-generator` 4.0.0. The package requires `sdk-runtime` 3.x and `typed-array` 1.5 or later. Review the generated enum and collection names, and use named arguments for grouped path parameters. [Runtime migration](https://github.com/sdk-generator/sdk-runtime/blob/v3.0.0/docs/MIGRATING.md) · [Generated collections](https://github.com/sdk-generator/sdk-generator/blob/v4.0.0/docs/COLLECTIONS.md)

## [0.4.0] — 2026-12-08

Regenerated from the same API contract with sdk-generator 3.0.0 and requires `sdk-generator/sdk-runtime ^2.1.0`. Operations now take separate body, query, header and cookie arguments where the contract declares them. Review signatures and generated input classes when upgrading. The [input migration guide](https://github.com/sdk-generator/sdk-generator/blob/v3.0.0/docs/SEPARATE_INPUTS.md) lists the new locations and examples.

## [0.3.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`SendGridSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.2.0] — 2026-12-03

Regenerated with sdk-generator 1.19.0 on `sdk-generator/sdk-runtime` `^1.16.0`: the 2 anyOf/oneOf classes say which branch a value belongs to by its marks (JSON type, required members, members with a few fixed values) instead of carrying the schemas of the models they reach. The same branches are picked as before.

## [0.1.2] — 2026-12-03

New package name: `sdk-generator/sendgrid-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/sendgrid-sdk`. The package declares `replace: dmorenof/sendgrid-sdk`, and `dmorenof/sendgrid-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.1] — 2026-11-25

Regenerated with sdk-generator 1.15.4: every collection and map says what it holds in its PHPDoc, so static analysis knows the type of each item (iterating a collection no longer gives `mixed` at PHPStan max). Requires `dmorenof/sdk-runtime` `^1.14.1`. Nothing changes at run time.

## [0.1.0] — 2026-11-25

First version, generated with sdk-generator 1.15.2 on sdk-runtime 1.13.0 from the contract in `contract/` (the 46 SendGrid product documents merged). Checked against the contract (generation, PHPStan at the maximum level, serialization of requests); not exercised against the live service.
