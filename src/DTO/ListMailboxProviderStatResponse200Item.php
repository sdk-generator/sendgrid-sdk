<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailboxProviderStatResponse200ItemStats;

final class ListMailboxProviderStatResponse200Item extends DTO
{
    public string $date;

    public ListMailboxProviderStatResponse200ItemStats $stats;
}
