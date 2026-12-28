<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Partners\Accounts\ByAccountID\Ips;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(min: 1, max: 5000)]
    public int $limit;

    public string $offset;
}
