<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SinglesendsLinkStatsResponse\Results;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AbPhase1;

final class Item extends DTO
{
    #[Required]
    public AbPhase1 $ab_phase;

    #[Required]
    public string $ab_variation;

    #[Required, Range(min: 1)]
    public int $clicks;

    #[Required]
    public string $url;

    #[Range(min: 0)]
    public int $url_location;
}
