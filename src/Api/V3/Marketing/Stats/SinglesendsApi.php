<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Stats;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{McStatsErrorResponse, SinglesendsResponse};
use \SendGridSDK\Query\V3\Marketing\Stats\Singlesends\Get;
use \SendGridSDK\Query\V3\Marketing\Stats\Singlesends\ById\Get as ByIdGet;

final class SinglesendsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendsResponse {
        /** @var SinglesendsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/singlesends',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SinglesendsResponse::class, 400 => McStatsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendsResponse {
        /** @var SinglesendsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/singlesends/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SinglesendsResponse::class, 400 => McStatsErrorResponse::class, 404 => null],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
