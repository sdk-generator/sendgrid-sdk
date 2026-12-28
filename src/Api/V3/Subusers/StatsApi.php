<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\CategoryStatsArray;
use \SendGridSDK\Query\V3\Subusers\Stats\Get;

final class StatsApi extends SendGridSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CategoryStatsArray {
        return self::call(
            method: Methods::GET,
            uri: '/v3/subusers/stats',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => CategoryStatsArray::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
