<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Subusers\BySubuserName\Stats;

final class Monthly extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/subusers/{subuser_name}/stats/monthly',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\DTOs\\Subuser\\Stats',
    ];

    /**
     * Retrieve the monthly email statistics for a single subuser
     *
     * **This endpoint allows you to retrive the monthly email statistics for a specific subuser.**
     *
     * When using the `sort_by_metric` to sort your stats by a specific metric, you can not sort by the following metrics:
     * `bounce_drops`, `deferred`, `invalid_emails`, `processed`, `spam_report_drops`, `spam_reports`, or `unsubscribe_drops`.
     *
     */
    public function get(string $subuser_name, ?\SendGridSDK\Params\Query\V3\Subusers\BySubuserName\Stats\Monthly\Get $query = null): \SendGridSDK\DTOs\Subuser\Stats
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\DTOs\Subuser\Stats $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['subuser_name' => $subuser_name], query: $query);
        return $result;
    }
}
