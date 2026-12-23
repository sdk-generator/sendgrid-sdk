<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    CreateIpPoolBody, CreateIpPoolResponse201, CreateIpPoolResponse401, DeleteIpPoolResponse401, GetIpPoolResponse200,
    GetIpPoolResponse401, IpAddressManagementErrorResponse, ListIpPoolResponse200, ListIpPoolResponse401,
    UpdateIpPoolBody, UpdateIpPoolResponse200, UpdateIpPoolResponse401
};
use \SendGridSDK\Query\{IncludeRegionQuery, ListIpPoolQuery};

final class V3SendIpsPoolsApi extends SendGridSDK
{
    public static function get(
        ?ListIpPoolQuery $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListIpPoolResponse200|stdClass {
        $connector = self::connection($connector, $server);
        /** @var ListIpPoolResponse200|stdClass $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/pools',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ['application/json' => ListIpPoolResponse200::class, 'application/xml' => stdClass::class], 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => ListIpPoolResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateIpPoolBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateIpPoolResponse201 {
        /** @var CreateIpPoolResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/pools',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => CreateIpPoolResponse201::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => CreateIpPoolResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByPoolid(
        string $poolid,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/send_ips/pools/{poolid}',
            path: new UriParams(['poolid' => $poolid]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => DeleteIpPoolResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByPoolid(
        string $poolid,
        ?IncludeRegionQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetIpPoolResponse200 {
        /** @var GetIpPoolResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/pools/{poolid}',
            path: new UriParams(['poolid' => $poolid]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetIpPoolResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => GetIpPoolResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPoolid(
        string $poolid,
        UpdateIpPoolBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): UpdateIpPoolResponse200 {
        /** @var UpdateIpPoolResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/send_ips/pools/{poolid}',
            path: new UriParams(['poolid' => $poolid]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => UpdateIpPoolResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => UpdateIpPoolResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
