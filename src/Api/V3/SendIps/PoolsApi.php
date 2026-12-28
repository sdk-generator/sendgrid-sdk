<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\SendIps;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Pools\Post;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Put;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Delete\Response401 as DeleteResponse401;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Get\{Response200 as GetResponse200, Response401 as GetResponse401};
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Put\{Response200 as PutResponse200, Response401 as PutResponse401};
use \SendGridSDK\DTOs\V3\SendIps\Pools\Get\{Response200, Response401};
use \SendGridSDK\DTOs\V3\SendIps\Pools\Post\{Response201, Response401 as PostResponse401};
use \SendGridSDK\Query\V3\SendIps\Pools\Get;
use \SendGridSDK\Query\V3\SendIps\Pools\ByPoolid\Get as ByPoolidGet;

final class PoolsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200|stdClass {
        $connector = self::connection($connector, $server);
        /** @var Response200|stdClass $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/pools',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ['application/json' => Response200::class, 'application/xml' => stdClass::class], 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response401::class], 500 => IpAddressManagementErrorResponse::class],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => PostResponse401::class], 500 => IpAddressManagementErrorResponse::class],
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
            responses: [204 => null, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => DeleteResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByPoolid(
        string $poolid,
        ?ByPoolidGet $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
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
            responses: [200 => GetResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => GetResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPoolid(
        string $poolid,
        Put|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PutResponse200 {
        /** @var PutResponse200 $result */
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
            responses: [200 => PutResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => PutResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
