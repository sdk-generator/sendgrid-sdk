<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetSegmentMcSegmentsQuery extends QueryParams
{
    public bool $query_json;
}
