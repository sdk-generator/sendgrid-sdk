<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListStatSubusersResponse200;
use \SendGridSDK\Query\ListStatSubusersQuery;

final class V3SubusersStatsApi extends SendGridSDK
{
    public static function get(
        ListStatSubusersQuery $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListStatSubusersResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/subusers/stats',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListStatSubusersResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
