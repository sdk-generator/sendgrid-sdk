<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\SortByDirection;

final class ListSubuserMonthlyStatQuery extends QueryParams
{
    #[Required]
    public string $date;

    public int $limit;

    public int $offset;

    public SortByDirection $sort_by_direction;

    public string $sort_by_metric;
}
