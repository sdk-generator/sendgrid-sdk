<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Teammates;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(min: 0, max: 500)]
    public int $limit;

    #[Range(min: 0)]
    public int $offset;
}
