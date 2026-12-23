<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Clients\Stats\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListClientStatResponse200ItemStats;

final class Item extends DTO
{
    public string $date;

    public ListClientStatResponse200ItemStats $stats;
}
