<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\Stats;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SubuserStats;
use \SendGridSDK\Query\V3\Subusers\Stats\Monthly\Get;

final class MonthlyApi extends SendGridSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubuserStats {
        return self::call(
            method: Methods::GET,
            uri: '/v3/subusers/stats/monthly',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SubuserStats::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
