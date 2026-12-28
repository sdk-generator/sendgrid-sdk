<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Categories\Stats\Sums;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\{AggregatedBy1, SortByDirection};

final class Get extends QueryParams
{
    public AggregatedBy1 $aggregated_by;

    public string $end_date;

    public int $limit;

    public int $offset;

    public SortByDirection $sort_by_direction;

    public string $sort_by_metric;

    #[Required]
    public string $start_date;
}
