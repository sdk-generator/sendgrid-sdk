<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\SendIps\Pools\ByPoolid;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchAdd\Post;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchAdd\Post\{Response200, Response401};

final class IpsBatchAddApi extends SendGridSDK
{
    public static function postByPoolid(
        string $poolid,
        Post|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/pools/{poolid}/ips:batchAdd',
            path: new UriParams(['poolid' => $poolid]),
            body: $body,
            contentType: 'application/json',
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
}
