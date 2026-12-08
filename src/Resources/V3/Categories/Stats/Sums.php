<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Categories\Stats;

final class Sums extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/categories/stats/sums',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\CategoryStats',
    ];

    /**
     * Retrieve sums of email stats for each category.
     *
     * **This endpoint allows you to retrieve the total sum of each email statistic for every category over the given date range.**
     *
     * If you do not define any query parameters, this endpoint will return a sum for each category in groups of 10.
     */
    public function get(?\SendGridSDK\Params\Query\V3\Categories\Stats\Sums\Get $query = null, ?\SendGridSDK\Headers\V3\Categories\Stats\Sums\Get $headers = null): \SendGridSDK\DTOs\CategoryStats
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\DTOs\CategoryStats $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
