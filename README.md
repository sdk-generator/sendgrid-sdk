# SendGrid SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/sendgrid-sdk.svg)](https://packagist.org/packages/sdk-generator/sendgrid-sdk)

**Typed PHP access to the Twilio SendGrid v3 API.**

Send mail, manage marketing contacts, lists and campaigns, templates, suppression lists, statistics, subusers, teammates and domain authentication from one SDK instead of one per product, with typed calls generated from the 46 SendGrid product contracts merged into one.

> Unofficial. Not affiliated with, endorsed by or supported by Twilio SendGrid. See [NOTICE.md](NOTICE.md).

## Install

Version `0.6.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/sendgrid-sdk:^0.6.0"
```

## Quick start

Count API keys visible to your account without printing the key records. Set `SENDGRID_API_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;
use \SendGridSDK\Api\V3\ApiKeysApi;

$key = getenv('SENDGRID_API_KEY') ?: throw new RuntimeException('Set SENDGRID_API_KEY.');
$connector = new Connector(
    ApiKeysApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['BearerAuth' => new Bearer($key)]),
);

$page = ApiKeysApi::get(connector: $connector);
echo count($page->result), " keys on this page\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 391 calls and their signatures.

## Upgrading from 0.5.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/sendgrid-sdk/blob/v0.5.0/README.md) covers the earlier release.

- Import resources from `SendGridSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\SendGridSDK\SendGridSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

391 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `marketing` | 66 |
| `contactdb` | 36 |
| `user` | 35 |
| `whitelabel` | 31 |
| `suppression` | 19 |
| `ips` | 16 |
| `send_ips` | 15 |
| `asm` | 14 |
| `subusers` | 14 |
| `mail_settings` | 13 |
| `partners` | 12 |
| `sso` | 12 |

…and 25 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- SendGrid publishes an official PHP library (`sendgrid/sendgrid`); this one is generated and unofficial.
- SendGrid publishes 46 separate contracts; the one in `contract/` is their merge (colliding names carry the product name, see NOTICE.md).
- The API resource names follow the request path, for example `SendGridSDK\Api\V3\ApiKeysApi`.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://www.twilio.com/docs/sendgrid/api-reference)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
