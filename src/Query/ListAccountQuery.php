<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ListAccountQuery extends QueryParams
{
    #[Range(max: 100)]
    public int $limit;

    public string $offset;
}
