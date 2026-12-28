<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SinglesendsResponse\Results;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\Metrics;
use \SendGridSDK\Enums\AbPhase;

final class Item extends DTO
{
    #[Required]
    public AbPhase $ab_phase;

    #[Required]
    public string $ab_variation;

    public string $aggregation;

    #[Required]
    public string $id;

    public Metrics $stats;
}
