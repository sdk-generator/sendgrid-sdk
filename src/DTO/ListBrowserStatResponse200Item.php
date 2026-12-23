<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBrowserStatResponse200ItemStats;

final class ListBrowserStatResponse200Item extends DTO
{
    public string $date;

    public ListBrowserStatResponse200ItemStats $stats;
}
