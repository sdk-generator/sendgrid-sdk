<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListParseStaticResponse200ItemStats;

final class ListParseStaticResponse200Item extends DTO
{
    #[Required]
    public string $date;

    #[Required]
    public ListParseStaticResponse200ItemStats $stats;
}
