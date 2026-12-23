<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListClientStatResponse200ItemStats;

final class ListClientStatResponse200Item extends DTO
{
    public string $date;

    public ListClientStatResponse200ItemStats $stats;
}
