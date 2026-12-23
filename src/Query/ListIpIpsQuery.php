<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\SortByDirection;

final class ListIpIpsQuery extends QueryParams
{
    public bool $exclude_whitelabels;

    public string $ip;

    #[Range(min: 1)]
    public int $limit;

    #[Range(min: 0)]
    public int $offset;

    public SortByDirection $sort_by_direction;

    public string $subuser;
}
