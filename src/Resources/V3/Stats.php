<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3;

final class Stats extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/stats',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\Stats\\Get\\StatsResponseArray',
    ];

    /**
     * Retrieve global email statistics
     *
     * **This endpoint allows you to retrieve all of your global email statistics between a given date range.**
     *
     * Parent accounts can see either aggregated stats for the parent account or aggregated stats for a subuser specified in the `on-behalf-of` header. Subuser accounts will see only their own stats.
     */
    public function get(?\SendGridSDK\Params\Query\V3\Stats\Get $query = null, ?\SendGridSDK\Headers\V3\Stats\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Stats\Get\StatsResponseArray
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\Collections\Responses\V3\Stats\Get\StatsResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
