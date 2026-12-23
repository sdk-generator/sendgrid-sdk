<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListIpIpsResponse200;
use \SendGridSDK\DTOs\IpsErrorResponse;
use \SendGridSDK\DTOs\V3\Ips\Post;
use \SendGridSDK\DTOs\V3\Ips\ByIpAddress\Get\Response200;
use \SendGridSDK\DTOs\V3\Ips\Post\Response201;
use \SendGridSDK\Query\ListIpIpsQuery;

final class V3IpsApi extends SendGridSDK
{
    public static function get(
        ?ListIpIpsQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListIpIpsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListIpIpsResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/ips',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class, 400 => IpsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByIpAddress(
        string $ip_address,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips/{ip_address}',
            path: new UriParams(['ip_address' => $ip_address]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
