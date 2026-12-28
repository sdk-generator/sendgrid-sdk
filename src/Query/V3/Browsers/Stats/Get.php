<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Browsers\Stats;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\AggregatedBy3;

final class Get extends QueryParams
{
    public AggregatedBy3 $aggregated_by;

    public string $browsers;

    public string $end_date;

    #[Required]
    public string $start_date;
}
