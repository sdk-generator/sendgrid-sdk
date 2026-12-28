<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Engagementquality\Subusers\Scores;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $after_key;

    #[Required]
    public string $date;

    #[Range(min: 0, max: 1000)]
    public int $limit;
}
