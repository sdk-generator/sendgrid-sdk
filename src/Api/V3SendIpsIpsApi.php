<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Ips\Post;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Patch;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Get\{Response200 as Response2002, Response401 as Response4013};
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Patch\{Response200 as Response2003, Response401 as Response4014};
use \SendGridSDK\DTOs\V3\SendIps\Ips\Get\{Response200, Response401};
use \SendGridSDK\DTOs\V3\SendIps\Ips\Post\{Response201, Response401 as Response4012};
use \SendGridSDK\Query\{IncludeRegionQuery, ListIpQuery};

final class V3SendIpsIpsApi extends SendGridSDK
{
    public static function get(
        ?ListIpQuery $query = null,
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
            responses: [201 => Response201::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4012::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByIp(
        string $ip,
        ?IncludeRegionQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
        /** @var Response2002 $result */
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
            responses: [200 => Response2002::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4013::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByIp(
        string $ip,
        Patch|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): Response2003 {
        /** @var Response2003 $result */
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
            responses: [200 => Response2003::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4014::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
