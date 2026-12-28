<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SubuserStats\Stats\Item;

use \SDKRuntime\Models\DTO;

final class Metrics extends DTO
{
    public int $blocks;

    public int $bounce_drops;

    public int $bounces;

    public int $clicks;

    public int $deferred;

    public int $delivered;

    public int $invalid_emails;

    public int $opens;

    public int $processed;

    public int $requests;

    public int $spam_report_drops;

    public int $spam_reports;

    public int $unique_clicks;

    public int $unique_opens;

    public int $unsubscribe_drops;

    public int $unsubscribes;
}
