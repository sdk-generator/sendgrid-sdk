<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListAssignedIpResponse200;

final class V3IpsAssignedApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): ListAssignedIpResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips/assigned',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListAssignedIpResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
