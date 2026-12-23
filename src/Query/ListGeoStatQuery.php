<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\{AggregatedBy3, Country};

final class ListGeoStatQuery extends QueryParams
{
    public AggregatedBy3 $aggregated_by;

    public Country $country;

    public string $end_date;

    #[Required]
    public string $start_date;
}
