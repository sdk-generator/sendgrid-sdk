<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\SendIps\Pools\ByPoolid;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchDelete\Post;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchDelete\Post\Response401;

final class IpsBatchDeleteApi extends SendGridSDK
{
    public static function postByPoolid(
        string $poolid,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/pools/{poolid}/ips:batchDelete',
            path: new UriParams(['poolid' => $poolid]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => Response401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }
}
