<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetSegmentMcSegments20Query extends QueryParams
{
    public bool $contacts_sample;
}
