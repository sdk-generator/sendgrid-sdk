<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ListSubUserAssignedToIpQuery extends QueryParams
{
    public int $after_key;

    #[Range(max: 100)]
    public int $limit;
}
