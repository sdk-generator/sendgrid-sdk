<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\User\Webhooks\Parse;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{ParseSetting, WebhooksErrorResponse};
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Delete\Response500 as DeleteResponse500;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Get\Response500 as GetResponse500;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Patch\Response500 as PatchResponse500;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Get\{Response200, Response500};
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Post\Response500 as PostResponse500;
use \SendGridSDK\Headers\V3\User\Webhooks\Parse\Settings\{Get, Post};
use \SendGridSDK\Headers\V3\User\Webhooks\Parse\Settings\ByHostname\{Delete, Get as ByHostnameGet, Patch};

final class SettingsApi extends SendGridSDK
{
    public static function get(
        Get $headers = new Get(),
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
        Post $headers = new Post(),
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
            responses: [201 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => PostResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByHostname(
        string $hostname,
        Delete $headers = new Delete(),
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
            responses: [204 => null, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => DeleteResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByHostname(
        string $hostname,
        ByHostnameGet $headers = new ByHostnameGet(),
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
            responses: [200 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => GetResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByHostname(
        string $hostname,
        ParseSetting|null $body = null,
        Patch $headers = new Patch(),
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
            responses: [200 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => PatchResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
