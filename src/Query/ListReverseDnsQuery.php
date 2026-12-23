<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ListReverseDnsQuery extends QueryParams
{
    public string $ip;

    public int $limit;

    #[Range(min: 0)]
    public int $offset;
}
