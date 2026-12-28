<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SubuserStats\Stats;

final class SubuserStats extends DTO
{
    public string $date;

    public Stats $stats;
}
