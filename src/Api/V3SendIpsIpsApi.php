<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddIpBody, AddIpResponse201, AddIpResponse401, GetIpResponse200, GetIpResponse401, IpAddressManagementErrorResponse,
    ListIpResponse200, ListIpResponse401, UpdateIpBody, UpdateIpResponse200, UpdateIpResponse401
};
use \SendGridSDK\Query\{IncludeRegionQuery, ListIpQuery};

final class V3SendIpsIpsApi extends SendGridSDK
{
    public static function get(
        ?ListIpQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListIpResponse200 {
        /** @var ListIpResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/ips',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListIpResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => ListIpResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        AddIpBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): AddIpResponse201 {
        /** @var AddIpResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/ips',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => AddIpResponse201::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => AddIpResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByIp(
        string $ip,
        ?IncludeRegionQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetIpResponse200 {
        /** @var GetIpResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/ips/{ip}',
            path: new UriParams(['ip' => $ip]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetIpResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => GetIpResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByIp(
        string $ip,
        UpdateIpBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): UpdateIpResponse200 {
        /** @var UpdateIpResponse200 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/send_ips/ips/{ip}',
            path: new UriParams(['ip' => $ip]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UpdateIpResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => UpdateIpResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
