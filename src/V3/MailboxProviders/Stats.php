<?php

declare(strict_types=1);

namespace SendGridSDK\V3\MailboxProviders;

final class Stats extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/mailbox_providers/stats [operationId: ListMailboxProviderStat] */
    /**
     * Retrieve email statistics by mailbox provider.
     *
     * **This endpoint allows you to retrieve your email statistics segmented by recipient mailbox provider.**
     *
     * By default, 500 items will be returned per request via the Advanced Stats API endpoints.
     *
     * Advanced Stats provide a more in-depth view of your email statistics and the actions taken by your recipients. You can segment these statistics by geographic location, device type, client type, browser, and mailbox provider. For more information about statistics, please see our [Statistics Overview](https://sendgrid.com/docs/ui/analytics-and-reporting/stats-overview/).
     */
    public static function get(?\SendGridSDK\Params\Query\V3\MailboxProviders\Stats\Get $query = null, ?\SendGridSDK\Headers\V3\MailboxProviders\Stats\Get $headers = null): \SendGridSDK\Collections\Responses\V3\MailboxProviders\Stats\Get\MailboxProvidersStatsResponseArray
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\MailboxProviders\Stats::class)->get($query, $headers);
    }
}
