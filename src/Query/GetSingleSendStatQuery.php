<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\GetSingleSendStatQueryGroupBy;
use \SendGridSDK\Enums\McStatsAggregatedBy;

final class GetSingleSendStatQuery extends QueryParams
{
    protected const array CSV = [
        'group_by',
    ];

    public McStatsAggregatedBy $aggregated_by;

    public string $end_date;

    public GetSingleSendStatQueryGroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    public string $start_date;

    public string $timezone;
}
