<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\Stats;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\CategoryStats;
use \SendGridSDK\Query\V3\Subusers\Stats\Sums\Get;

final class SumsApi extends SendGridSDK
{
    public static function get(
        Get $query,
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
