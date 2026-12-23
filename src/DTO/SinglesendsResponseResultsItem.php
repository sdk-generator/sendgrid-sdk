<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AbPhase;

final class SinglesendsResponseResultsItem extends DTO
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
