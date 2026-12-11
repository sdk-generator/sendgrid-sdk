<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Marketing\Stats\Singlesends\ById;

final class Links extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/marketing/stats/singlesends/{id}/links',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\SendGridSDK\\DTOs\\Mc\\StatsError\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\stdClass',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\SinglesendsLinkStatsResponse',
    ];

    /**
     * Get Single Send Click Tracking Stats by ID
     *
     * **This endpoint lets you retrieve click-tracking stats for one Single Send**.
     *
     * The stats returned list the URLs embedded in the specified Single Send and the number of clicks each one received.
     */
    public function get(string $id, ?\SendGridSDK\Params\Query\V3\Marketing\Stats\Singlesends\ById\Links\Get $query = null): \SendGridSDK\DTOs\SinglesendsLinkStatsResponse
    {
        /** @var \SendGridSDK\DTOs\SinglesendsLinkStatsResponse $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['id' => $id], query: $query);
        return $result;
    }
}
