<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListIpAssignedToIpPoolQuery extends QueryParams
{
    public int $after_key;

    public bool $include_region;

    public int $limit;
}
