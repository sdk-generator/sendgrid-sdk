<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Subusers\Stats\Sums;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\SortByDirection2;

final class Get extends QueryParams
{
    public string $aggregated_by;

    public string $end_date;

    public int $limit;

    public int $offset;

    public SortByDirection2 $sort_by_direction;

    public string $sort_by_metric;

    #[Required]
    public string $start_date;
}
