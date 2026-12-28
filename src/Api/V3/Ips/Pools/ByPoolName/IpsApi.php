<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Ips\Pools\ByPoolName;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Ips\Post;
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Ips\ByIp\Delete\Response404 as DeleteResponse404;
use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Ips\Post\{Response201, Response404};
use \SendGridSDK\Path\V3\Ips\Pools\ByPoolName\Ips\ByIp;

final class IpsApi extends SendGridSDK
{
    public static function postByPoolName(
        string $pool_name,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/ips/pools/{pool_name}/ips',
            path: new UriParams(['pool_name' => $pool_name]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [201 => Response201::class, 404 => Response404::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByPoolNameAndIp(
        ByIp $path,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/ips/pools/{pool_name}/ips/{ip}',
            path: $path,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 404 => DeleteResponse404::class],
            connector: self::connection($connector, $server),
        );
    }
}
