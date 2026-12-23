<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Browsers\Stats\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListBrowserStatResponse200ItemStats;

final class Item extends DTO
{
    public string $date;

    public ListBrowserStatResponse200ItemStats $stats;
}
