<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\{GetAutomationStatQueryGroupBy, Strings};
use \SendGridSDK\Enums\McStatsAggregatedBy;

final class GetAutomationStatQuery extends QueryParams
{
    protected const array CSV = [
        'group_by',
        'step_ids',
    ];

    public McStatsAggregatedBy $aggregated_by;

    public string $end_date;

    public GetAutomationStatQueryGroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    public string $start_date;

    public Strings $step_ids;

    public string $timezone;
}
