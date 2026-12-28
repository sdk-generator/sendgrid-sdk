<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\SendIps;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Ips\Post;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Patch;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Get\{Response200 as GetResponse200, Response401 as GetResponse401};
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Patch\{Response200 as PatchResponse200, Response401 as PatchResponse401};
use \SendGridSDK\DTOs\V3\SendIps\Ips\Get\{Response200, Response401};
use \SendGridSDK\DTOs\V3\SendIps\Ips\Post\{Response201, Response401 as PostResponse401};
use \SendGridSDK\Query\V3\SendIps\Ips\Get;
use \SendGridSDK\Query\V3\SendIps\Ips\ByIp\Get as ByIpGet;

final class IpsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/ips',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => PostResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByIp(
        string $ip,
        ?ByIpGet $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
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
            responses: [200 => GetResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => GetResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByIp(
        string $ip,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): PatchResponse200 {
        /** @var PatchResponse200 $result */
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
            responses: [200 => PatchResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => PatchResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
