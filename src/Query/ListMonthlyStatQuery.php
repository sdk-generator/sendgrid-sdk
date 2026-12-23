<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\{SortByDirection1, SortByMetric};

final class ListMonthlyStatQuery extends QueryParams
{
    #[Required]
    public string $date;

    public int $limit;

    public int $offset;

    public SortByDirection1 $sort_by_direction;

    public SortByMetric $sort_by_metric;

    public string $subuser;
}
