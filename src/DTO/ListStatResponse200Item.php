<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListStatResponse200ItemStats;

final class ListStatResponse200Item extends DTO
{
    #[Required]
    public string $date;

    #[Required]
    public ListStatResponse200ItemStats $stats;
}
