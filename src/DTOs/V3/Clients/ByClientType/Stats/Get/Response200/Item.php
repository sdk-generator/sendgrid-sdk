<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Clients\ByClientType\Stats\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetClientStatResponse200ItemStats;

final class Item extends DTO
{
    public string $date;

    public GetClientStatResponse200ItemStats $stats;
}
