<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ParseSetting, WebhooksErrorResponse};
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Delete\Response500 as Response5003;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Get\Response500 as Response5004;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Patch\Response500 as Response5005;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Get\{Response200, Response500};
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Post\Response500 as Response5002;
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3UserWebhooksParseSettingsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/parse/settings',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => Response500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        ParseSetting|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ParseSetting {
        /** @var ParseSetting $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/user/webhooks/parse/settings',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => Response5002::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByHostname(
        string $hostname,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/user/webhooks/parse/settings/{hostname}',
            path: new UriParams(['hostname' => $hostname]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => Response5003::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByHostname(
        string $hostname,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ParseSetting {
        /** @var ParseSetting $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/parse/settings/{hostname}',
            path: new UriParams(['hostname' => $hostname]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => Response5004::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByHostname(
        string $hostname,
        ParseSetting|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ParseSetting {
        /** @var ParseSetting $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/user/webhooks/parse/settings/{hostname}',
            path: new UriParams(['hostname' => $hostname]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => Response5005::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
