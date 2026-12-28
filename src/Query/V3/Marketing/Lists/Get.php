<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Lists;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(min: 1, max: 1000)]
    public float $page_size;

    public string $page_token;
}
