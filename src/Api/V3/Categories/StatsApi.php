<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Categories;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\CategoryStatsArray;
use \SendGridSDK\Headers\V3\Categories\Stats\Get as StatsGet;
use \SendGridSDK\Query\V3\Categories\Stats\Get;

final class StatsApi extends SendGridSDK
{
    public static function get(
        Get $query,
        StatsGet $headers = new StatsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CategoryStatsArray {
        return self::call(
            method: Methods::GET,
            uri: '/v3/categories/stats',
            query: $query,
            headers: $headers,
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
