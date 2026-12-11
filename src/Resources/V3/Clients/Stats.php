<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Clients;

final class Stats extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/clients/stats',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\Clients\\Stats\\Get\\ClientsStatsResponseArray',
    ];

    /**
     * Retrieve email statistics by client type.
     *
     * **This endpoint allows you to retrieve your email statistics segmented by client type.**
     *
     * By default, 500 items will be returned per request via the Advanced Stats API endpoints.
     *
     * Advanced Stats provide a more in-depth view of your email statistics and the actions taken by your recipients. You can segment these statistics by geographic location, device type, client type, browser, and mailbox provider. For more information about statistics, please see our [Statistics Overview](https://sendgrid.com/docs/ui/analytics-and-reporting/stats-overview/).
     */
    public function get(?\SendGridSDK\Params\Query\V3\Clients\Stats\Get $query = null, ?\SendGridSDK\Headers\V3\Clients\Stats\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Clients\Stats\Get\ClientsStatsResponseArray
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\Collections\Responses\V3\Clients\Stats\Get\ClientsStatsResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
