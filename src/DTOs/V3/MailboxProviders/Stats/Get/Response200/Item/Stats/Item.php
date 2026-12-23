<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailboxProviders\Stats\Get\Response200\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AdvancedStatsMailboxProvider;

final class Item extends DTO
{
    public AdvancedStatsMailboxProvider $metrics;

    public string $name;

    public string $type;
}
