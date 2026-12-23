<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AbPhase;

final class SinglesendsLinkStatsResponseResultsItem extends DTO
{
    #[Required]
    public AbPhase $ab_phase;

    #[Required]
    public string $ab_variation;

    #[Required, Range(min: 1)]
    public int $clicks;

    #[Required]
    public string $url;

    #[Range(min: 0)]
    public int $url_location;
}
