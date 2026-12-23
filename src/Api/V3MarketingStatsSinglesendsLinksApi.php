<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTOs\{McStatsErrorResponse, SinglesendsLinkStatsResponse};
use \SendGridSDK\Query\ListSingleSendTrackingStatQuery;

final class V3MarketingStatsSinglesendsLinksApi extends SendGridSDK
{
    public static function getById(
        string $id,
        ?ListSingleSendTrackingStatQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SinglesendsLinkStatsResponse {
        /** @var SinglesendsLinkStatsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/marketing/stats/singlesends/{id}/links',
            path: new UriParams(['id' => $id]),
            query: $query,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => SinglesendsLinkStatsResponse::class, 400 => McStatsErrorResponse::class, 404 => stdClass::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
