<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListIpPoolIpsResponse200;
use \SendGridSDK\DTOs\IpPools200;
use \SendGridSDK\DTOs\V3\Ips\Pools\Post;
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Put;
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Delete\Response404;
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Get\{Response200, Response404 as Response4042};
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Put\Response404 as Response4043;

final class V3IpsPoolsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListIpPoolIpsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips/pools',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListIpPoolIpsResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpPools200 {
        return self::call(
            method: Methods::POST,
            uri: '/v3/ips/pools',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpPools200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByPoolName(
        string $pool_name,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/ips/pools/{pool_name}',
            path: new UriParams(['pool_name' => $pool_name]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => Response404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByPoolName(
        string $pool_name,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/ips/pools/{pool_name}',
            path: new UriParams(['pool_name' => $pool_name]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 404 => Response4042::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPoolName(
        string $pool_name,
        Put|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpPools200 {
        /** @var IpPools200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/ips/pools/{pool_name}',
            path: new UriParams(['pool_name' => $pool_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpPools200::class, 404 => Response4043::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
