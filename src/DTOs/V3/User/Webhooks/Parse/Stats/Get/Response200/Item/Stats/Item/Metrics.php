<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Stats\Get\Response200\Item\Stats\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Metrics extends DTO
{
    #[Required]
    public float $received;
}
