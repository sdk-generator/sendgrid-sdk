<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Stats\Automations\ById;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\Marketing\Stats\Automations\ById\Get\Query\GroupBy;
use \SendGridSDK\Enums\McStatsAggregatedBy;

final class Get extends QueryParams
{
    protected const array CSV = [
        'group_by',
        'step_ids',
    ];

    public McStatsAggregatedBy $aggregated_by;

    public string $end_date;

    public GroupBy $group_by;

    #[Range(min: 1, max: 50)]
    public int $page_size;

    public string $page_token;

    public string $start_date;

    public Strings $step_ids;

    public string $timezone;
}
