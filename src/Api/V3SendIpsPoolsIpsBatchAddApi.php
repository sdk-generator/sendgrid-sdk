<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    AddIpsToIpPoolBody, AddIpsToIpPoolResponse200, AddIpsToIpPoolResponse401, IpAddressManagementErrorResponse
};

final class V3SendIpsPoolsIpsBatchAddApi extends SendGridSDK
{
    public static function postByPoolid(
        string $poolid,
        AddIpsToIpPoolBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AddIpsToIpPoolResponse200 {
        /** @var AddIpsToIpPoolResponse200 $result */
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
            responses: [200 => AddIpsToIpPoolResponse200::class, 400 => IpAddressManagementErrorResponse::class, 401 => ['application/json' => IpAddressManagementErrorResponse::class, 'application/xml' => AddIpsToIpPoolResponse401::class], 500 => IpAddressManagementErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
