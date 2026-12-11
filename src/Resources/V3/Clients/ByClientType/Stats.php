<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Clients\ByClientType;

final class Stats extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/clients/{client_type}/stats',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\Clients\\ByClientType\\Stats\\Get\\ByClientTypeStatsResponseArray',
    ];

    /**
     * Retrieve stats by a specific client type.
     *
     * **This endpoint allows you to retrieve your email statistics segmented by a specific client type.**
     *
     * By default, 500 items will be returned per request via the Advanced Stats API endpoints.
     *
     * ### Available Client Types
     * - phone
     * - tablet
     * - webmail
     * - desktop
     *
     * Advanced Stats provide a more in-depth view of your email statistics and the actions taken by your recipients. You can segment these statistics by geographic location, device type, client type, browser, and mailbox provider. For more information about statistics, please see our [Statistics Overview](https://sendgrid.com/docs/ui/analytics-and-reporting/stats-overview/).
     */
    public function get(\SendGridSDK\Enums\ClientTypeEnum $client_type, ?\SendGridSDK\Params\Query\V3\Clients\ByClientType\Stats\Get $query = null, ?\SendGridSDK\Headers\V3\Clients\ByClientType\Stats\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Clients\ByClientType\Stats\Get\ByClientTypeStatsResponseArray
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\Collections\Responses\V3\Clients\ByClientType\Stats\Get\ByClientTypeStatsResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['client_type' => $client_type], query: $query, headers: $headers);
        return $result;
    }
}
