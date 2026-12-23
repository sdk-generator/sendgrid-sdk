<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListEngagementQualityScoreResponse200, ListEngagementQualityScoreResponse400, ListEngagementQualityScoreResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListEngagementQualityScoreQuery;

final class V3EngagementqualityScoresApi extends SendGridSDK
{
    public static function get(
        ListEngagementQualityScoreQuery $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/v3/engagementquality/scores',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListEngagementQualityScoreResponse200::class, 202 => 'mixed', 400 => ListEngagementQualityScoreResponse400::class, 401 => 'mixed', 500 => ListEngagementQualityScoreResponse500::class],
            connector: self::connection($connector, $server),
        );
    }
}
