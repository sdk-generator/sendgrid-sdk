<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\ListRemainingIpCountResponse200;

final class V3IpsRemainingApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListRemainingIpCountResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips/remaining',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListRemainingIpCountResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
