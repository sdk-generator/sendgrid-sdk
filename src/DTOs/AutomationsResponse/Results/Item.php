<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\AutomationsResponse\Results;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\Metrics;

final class Item extends DTO
{
    #[Required]
    public string $aggregation;

    #[Required]
    public string $id;

    public Metrics $stats;

    #[Required]
    public string $step_id;
}
