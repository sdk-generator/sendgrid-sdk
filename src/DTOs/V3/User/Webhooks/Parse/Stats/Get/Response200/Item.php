<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Stats\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\User\Webhooks\Parse\Stats\Get\Response200\Item\Stats;

final class Item extends DTO
{
    #[Required]
    public string $date;

    #[Required]
    public Stats $stats;
}
