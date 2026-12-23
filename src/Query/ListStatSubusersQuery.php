<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\AggregatedBy1;

final class ListStatSubusersQuery extends QueryParams
{
    public AggregatedBy1 $aggregated_by;

    public string $end_date;

    public int $limit;

    public int $offset;

    #[Required]
    public string $start_date;

    #[Required]
    public string $subusers;
}
