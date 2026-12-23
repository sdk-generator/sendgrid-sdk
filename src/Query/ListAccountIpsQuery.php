<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ListAccountIpsQuery extends QueryParams
{
    #[Range(min: 1, max: 5000)]
    public int $limit;

    public string $offset;
}
