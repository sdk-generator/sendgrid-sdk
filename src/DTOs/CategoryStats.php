<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CategoryStats\Stats;

final class CategoryStats extends DTO
{
    #[Required]
    public string $date;

    public Stats $stats;
}
