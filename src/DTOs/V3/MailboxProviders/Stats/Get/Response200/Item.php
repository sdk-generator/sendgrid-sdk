<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailboxProviders\Stats\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailboxProviderStatResponse200ItemStats;

final class Item extends DTO
{
    public string $date;

    public ListMailboxProviderStatResponse200ItemStats $stats;
}
