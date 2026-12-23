<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListSubuserEngagementQualityScoreResponse200, ListSubuserEngagementQualityScoreResponse400,
    ListSubuserEngagementQualityScoreResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\ListSubuserEngagementQualityScoreQuery;

final class V3EngagementqualitySubusersScoresApi extends SendGridSDK
{
    public static function get(
        ListSubuserEngagementQualityScoreQuery $query,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListSubuserEngagementQualityScoreResponse200|null {
        /** @var ListSubuserEngagementQualityScoreResponse200|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/engagementquality/subusers/scores',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListSubuserEngagementQualityScoreResponse200::class, 202 => null, 400 => ListSubuserEngagementQualityScoreResponse400::class, 401 => 'mixed', 403 => null, 404 => null, 500 => ListSubuserEngagementQualityScoreResponse500::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }
}
