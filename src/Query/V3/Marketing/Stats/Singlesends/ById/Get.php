<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Stats\Singlesends\ById;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\V3\Marketing\Stats\Singlesends\ById\Get\Query\GroupBy;
use \SendGridSDK\Enums\McStatsAggregatedBy;

final class Get extends QueryParams
{
    protected const array CSV = [
        'group_by',
    ];

    public McStatsAggregatedBy $aggregated_by;

    public string $end_date;

    public GroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    public string $start_date;

    public string $timezone;
}
