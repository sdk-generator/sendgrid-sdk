<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Stats\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListParseStaticResponse200ItemStats;

final class Item extends DTO
{
    #[Required]
    public string $date;

    #[Required]
    public ListParseStaticResponse200ItemStats $stats;
}
