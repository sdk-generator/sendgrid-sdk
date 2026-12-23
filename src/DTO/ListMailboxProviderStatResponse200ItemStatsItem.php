<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListMailboxProviderStatResponse200ItemStatsItem extends DTO
{
    public AdvancedStatsMailboxProvider $metrics;

    public string $name;

    public string $type;
}
