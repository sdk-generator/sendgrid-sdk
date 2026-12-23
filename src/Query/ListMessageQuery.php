<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class ListMessageQuery extends QueryParams
{
    #[Range(min: 1, max: 1000)]
    public float $limit;

    #[Required]
    public string $query;
}
