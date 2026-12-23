<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\CategoryStats\Stats;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\CategoryStats\Stats\Item\Metrics;

final class Item extends DTO
{
    public Metrics $metrics;

    public string $name;

    #[Required]
    public string $type;
}
