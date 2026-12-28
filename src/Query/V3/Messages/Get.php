<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Messages;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(min: 1, max: 1000)]
    public float $limit;

    #[Required]
    public string $query;
}
