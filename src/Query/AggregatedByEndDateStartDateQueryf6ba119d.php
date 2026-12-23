<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\AggregatedBy2;

final class AggregatedByEndDateStartDateQueryf6ba119d extends QueryParams
{
    public AggregatedBy2 $aggregated_by;

    public string $end_date;

    #[Required]
    public string $start_date;
}
