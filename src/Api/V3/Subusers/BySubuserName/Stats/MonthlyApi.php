<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Subusers\BySubuserName\Stats;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\SubuserStats;
use \SendGridSDK\Query\V3\Subusers\BySubuserName\Stats\Monthly\Get;

final class MonthlyApi extends SendGridSDK
{
    public static function getBySubuserName(
        string $subuser_name,
        Get $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SubuserStats {
        return self::call(
            method: Methods::GET,
            uri: '/v3/subusers/{subuser_name}/stats/monthly',
            path: new UriParams(['subuser_name' => $subuser_name]),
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
