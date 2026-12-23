<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    IpAddressManagementErrorResponse, ListSubUserAssignedToIpResponse200, ListSubUserAssignedToIpResponse401
};
use \SendGridSDK\Query\ListSubUserAssignedToIpQuery;

final class V3SendIpsIpsSubusersApi extends SendGridSDK
{
    public static function getByIp(
        string $ip,
        ?ListSubUserAssignedToIpQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): ListSubUserAssignedToIpResponse200 {
        /** @var ListSubUserAssignedToIpResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/send_ips/ips/{ip}/subusers',
            path: new UriParams(['ip' => $ip]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSubUserAssignedToIpResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => ListSubUserAssignedToIpResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
