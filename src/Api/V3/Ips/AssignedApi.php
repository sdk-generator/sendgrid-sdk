<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Ips;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Ips\Assigned\Get\Response200;

final class AssignedApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = 'https://api.sendgrid.com',
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/ips/assigned',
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
