<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AutomationsResponseResultsItem extends DTO
{
    #[Required]
    public string $aggregation;

    #[Required]
    public string $id;

    public Metrics $stats;

    #[Required]
    public string $step_id;
}
