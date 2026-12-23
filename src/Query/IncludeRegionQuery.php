<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class IncludeRegionQuery extends QueryParams
{
    public bool $include_region;
}
