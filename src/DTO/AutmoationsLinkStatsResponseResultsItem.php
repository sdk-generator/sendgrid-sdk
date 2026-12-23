<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class AutmoationsLinkStatsResponseResultsItem extends DTO
{
    #[Required, Range(min: 1)]
    public int $clicks;

    #[Required]
    public string $step_id;

    #[Required]
    public string $url;

    #[Range(min: 0)]
    public int $url_location;
}
