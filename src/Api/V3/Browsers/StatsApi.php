<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Browsers;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\V3\Browsers\Stats\Get\Response200;
use \SendGridSDK\Headers\V3\Browsers\Stats\Get as StatsGet;
use \SendGridSDK\Query\V3\Browsers\Stats\Get;

final class StatsApi extends SendGridSDK
{
    public static function get(
        Get $query,
        StatsGet $headers = new StatsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/browsers/stats',
            query: $query,
            headers: $headers,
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
