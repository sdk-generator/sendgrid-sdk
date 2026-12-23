<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\WebhooksAggregatedBy;

final class ListParseStaticQuery extends QueryParams
{
    public WebhooksAggregatedBy $aggregated_by;

    public string $end_date;

    public string $limit;

    public string $offset;

    #[Required]
    public string $start_date;
}
