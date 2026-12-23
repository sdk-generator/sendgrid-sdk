<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\Collections\ListReputationResponse200;
use \SendGridSDK\Query\ListReputationQuery;

final class V3SubusersReputationsApi extends SendGridSDK
{
    public static function get(
        ?ListReputationQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListReputationResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/v3/subusers/reputations',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListReputationResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
