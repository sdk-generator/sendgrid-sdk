<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\MailboxProviders;

final class Stats extends \SendGridSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/mailbox_providers/stats',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\MailboxProviders\\Stats\\Get\\MailboxProvidersStatsResponseArray',
    ];

    /**
     * Retrieve email statistics by mailbox provider.
     *
     * **This endpoint allows you to retrieve your email statistics segmented by recipient mailbox provider.**
     *
     * By default, 500 items will be returned per request via the Advanced Stats API endpoints.
     *
     * Advanced Stats provide a more in-depth view of your email statistics and the actions taken by your recipients. You can segment these statistics by geographic location, device type, client type, browser, and mailbox provider. For more information about statistics, please see our [Statistics Overview](https://sendgrid.com/docs/ui/analytics-and-reporting/stats-overview/).
     */
    public function get(?\SendGridSDK\Params\Query\V3\MailboxProviders\Stats\Get $query = null, ?\SendGridSDK\Headers\V3\MailboxProviders\Stats\Get $headers = null): \SendGridSDK\Collections\Responses\V3\MailboxProviders\Stats\Get\MailboxProvidersStatsResponseArray
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \SendGridSDK\Collections\Responses\V3\MailboxProviders\Stats\Get\MailboxProvidersStatsResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
