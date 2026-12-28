<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Stats;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{AutomationsResponse, McStatsErrorResponse};
use \SendGridSDK\Query\V3\Marketing\Stats\Automations\Get;
use \SendGridSDK\Query\V3\Marketing\Stats\Automations\ById\Get as ByIdGet;

final class AutomationsApi extends SendGridSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AutomationsResponse {
        /** @var AutomationsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/automations',
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AutomationsResponse::class, 400 => McStatsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AutomationsResponse {
        /** @var AutomationsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/automations/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AutomationsResponse::class, 400 => McStatsErrorResponse::class, 404 => null],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
