<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Pools\Post;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Put;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Delete\Response401 as Response4013;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Get\{Response200 as Response2002, Response401 as Response4014};
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Put\{Response200 as Response2003, Response401 as Response4015};
use \SendGridSDK\DTOs\V3\SendIps\Pools\Get\{Response200, Response401};
use \SendGridSDK\DTOs\V3\SendIps\Pools\Post\{Response201, Response401 as Response4012};
use \SendGridSDK\Query\{IncludeRegionQuery, ListIpPoolQuery};

final class V3SendIpsPoolsApi extends SendGridSDK
{
    public static function get(
        ?ListIpPoolQuery $query = null,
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
            responses: [201 => Response201::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4012::class], 500 => IpAddressManagementErrorResponse::class],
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
            responses: [204 => null, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4013::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    public static function getByPoolid(
        string $poolid,
        ?IncludeRegionQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2002 {
        /** @var Response2002 $result */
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
            responses: [200 => Response2002::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4014::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPoolid(
        string $poolid,
        Put|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response2003 {
        /** @var Response2003 $result */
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
            responses: [200 => Response2003::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response4015::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
