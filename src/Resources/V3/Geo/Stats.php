<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Geo;

final class Stats extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/geo/stats',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\Geo\\Stats\\Get\\GeoStatsResponseArray',
    ];

    /**
     * Retrieve email statistics by country and state/province.
     *
     * **This endpoint allows you to retrieve your email statistics segmented by country and state/province.**
     * By default, 500 items will be returned per request via the Advanced Stats API endpoints.
     * For Regional (EU) subusers, this service is not available due to PII restrictions.
     * Advanced Stats provide a more in-depth view of your email statistics and the actions taken by your recipients. You can segment these statistics by geographic location, device type, client type, browser, and mailbox provider. For more information about statistics, please see our [User Guide](https://wwww.twilio.com/docs/sendgrid/ui/analytics-and-reporting/stats-overview).
     */
    public function get(?\SendGridSDK\Params\Query\V3\Geo\Stats\Get $query = null, ?\SendGridSDK\Headers\V3\Geo\Stats\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Geo\Stats\Get\GeoStatsResponseArray
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\Collections\Responses\V3\Geo\Stats\Get\GeoStatsResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
