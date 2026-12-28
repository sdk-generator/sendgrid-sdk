<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Categories\Stats;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\CategoryStats;
use \SendGridSDK\Headers\V3\Categories\Stats\Sums\Get as SumsGet;
use \SendGridSDK\Query\V3\Categories\Stats\Sums\Get;

final class SumsApi extends SendGridSDK
{
    public static function get(
        Get $query,
        SumsGet $headers = new SumsGet(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CategoryStats {
        return self::call(
            method: Methods::GET,
            uri: '/v3/categories/stats/sums',
            query: $query,
            headers: $headers,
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
