<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddSubUsersToIpBody, AddSubUsersToIpResponse200, AddSubUsersToIpResponse401, IpAddressManagementErrorResponse
};

final class V3SendIpsIpsSubusersBatchAddApi extends SendGridSDK
{
    public static function postByIp(
        string $ip,
        AddSubUsersToIpBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): AddSubUsersToIpResponse200 {
        /** @var AddSubUsersToIpResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/send_ips/ips/{ip}/subusers:batchAdd',
            path: new UriParams(['ip' => $ip]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AddSubUsersToIpResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => AddSubUsersToIpResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
