<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateParseSettingResponse500, DeleteParseSettingResponse500, GetParseSettingResponse500,
    ListParseSettingResponse200, ListParseSettingResponse500, ParseSetting, UpdateParseSettingResponse500,
    WebhooksErrorResponse
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3UserWebhooksParseSettingsApi extends SendGridSDK
{
    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListParseSettingResponse200 {
        /** @var ListParseSettingResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/user/webhooks/parse/settings',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListParseSettingResponse200::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => ListParseSettingResponse500::class],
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
            responses: [201 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => CreateParseSettingResponse500::class],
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
            responses: [204 => null, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => DeleteParseSettingResponse500::class],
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
            responses: [200 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => GetParseSettingResponse500::class],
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
            responses: [200 => ParseSetting::class, 401 => WebhooksErrorResponse::class, 403 => WebhooksErrorResponse::class, 404 => WebhooksErrorResponse::class, 500 => UpdateParseSettingResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
