<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Partners\Accounts;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(max: 100)]
    public int $limit;

    public string $offset;
}
