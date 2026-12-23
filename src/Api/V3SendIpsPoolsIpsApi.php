<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\IpAddressManagementErrorResponse;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get\{Response200, Response401};
use \SendGridSDK\Query\ListIpAssignedToIpPoolQuery;

final class V3SendIpsPoolsIpsApi extends SendGridSDK
{
    public static function getByPoolid(
        string $poolid,
        ?ListIpAssignedToIpPoolQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/pools/{poolid}/ips',
            path: new UriParams(['poolid' => $poolid]),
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
}
