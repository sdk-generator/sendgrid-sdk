<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Engagementquality\Scores;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
