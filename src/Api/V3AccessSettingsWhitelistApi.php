<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddIpToAllowListBody, AddIpToAllowListResponse500, DeleteAllowedIpsBody, DeleteAllowedIpsResponse500,
    IpAccessManagement2xx, IpAccessManagementErrorResponse, ListAllowedIpResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;

final class V3AccessSettingsWhitelistApi extends SendGridSDK
{
    public static function delete(
        DeleteAllowedIpsBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/access_settings/whitelist',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => DeleteAllowedIpsResponse500::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function get(
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpAccessManagement2xx {
        /** @var IpAccessManagement2xx $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/access_settings/whitelist',
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpAccessManagement2xx::class, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => ListAllowedIpResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        AddIpToAllowListBody|null $body = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpAccessManagement2xx {
        /** @var IpAccessManagement2xx $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/access_settings/whitelist',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => IpAccessManagement2xx::class, 401 => IpAccessManagementErrorResponse::class, 403 => IpAccessManagementErrorResponse::class, 404 => IpAccessManagementErrorResponse::class, 500 => AddIpToAllowListResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByRuleId(
        string $rule_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/access_settings/whitelist/{rule_id}',
            path: new UriParams(['rule_id' => $rule_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByRuleId(
        string $rule_id,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpAccessManagement2xx {
        return self::call(
            method: Methods::GET,
            uri: '/v3/access_settings/whitelist/{rule_id}',
            path: new UriParams(['rule_id' => $rule_id]),
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpAccessManagement2xx::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
