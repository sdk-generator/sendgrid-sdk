<?php
declare(strict_types=1);

namespace SendGridSDK\Api\V3\Marketing\Stats\Automations\ById;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{AutmoationsLinkStatsResponse, McStatsErrorResponse};
use \SendGridSDK\Query\V3\Marketing\Stats\Automations\ById\Links\Get;

final class LinksApi extends SendGridSDK
{
    public static function getById(
        string $id,
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AutmoationsLinkStatsResponse {
        /** @var AutmoationsLinkStatsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/automations/{id}/links',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => AutmoationsLinkStatsResponse::class, 400 => McStatsErrorResponse::class, 404 => McStatsErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
