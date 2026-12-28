<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Ips;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\IpWarmup200;
use \SendGridSDK\DTOs\V3\Ips\Warmup\Post;
use \SendGridSDK\DTOs\V3\Ips\Warmup\ByIpAddress\Delete\Response404 as DeleteResponse404;
use \SendGridSDK\DTOs\V3\Ips\Warmup\ByIpAddress\Get\Response404 as GetResponse404;
use \SendGridSDK\DTOs\V3\Ips\Warmup\Post\Response404;

final class WarmupApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpWarmup200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips/warmup',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpWarmup200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpWarmup200 {
        /** @var IpWarmup200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/ips/warmup',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpWarmup200::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByIpAddress(
        string $ip_address,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/ips/warmup/{ip_address}',
            path: new UriParams(['ip_address' => $ip_address]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => DeleteResponse404::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByIpAddress(
        string $ip_address,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): IpWarmup200 {
        /** @var IpWarmup200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/ips/warmup/{ip_address}',
            path: new UriParams(['ip_address' => $ip_address]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => IpWarmup200::class, 404 => GetResponse404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
