<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Geo\Stats\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListGeoStatResponse200ItemStats;

final class Item extends DTO
{
    public string $date;

    public ListGeoStatResponse200ItemStats $stats;
}
