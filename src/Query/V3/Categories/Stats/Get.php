<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Categories\Stats;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\StatsAggregatedBy;

final class Get extends QueryParams
{
    public StatsAggregatedBy $aggregated_by;

    #[Required]
    public string $categories;

    public string $end_date;

    #[Required]
    public string $start_date;
}
