<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\CategoryStats;
use \SendGridSDK\Query\ListStatSumQuery;

final class V3SubusersStatsSumsApi extends SendGridSDK
{
    public static function get(
        ListStatSumQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CategoryStats {
        return self::call(
            method: Methods::GET,
            uri: '/v3/subusers/stats/sums',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => CategoryStats::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
