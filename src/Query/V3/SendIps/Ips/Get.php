<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\SendIps\Ips;

use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\Region7;

final class Get extends QueryParams
{
    public int $after_key;

    public string $before_key;

    public int $end_added_at;

    public bool $include_region;

    public string $ip;

    public bool $is_enabled;

    public bool $is_leased;

    public bool $is_parent_assigned;

    public int $limit;

    public string $pool;

    public Region7 $region;

    public int $start_added_at;
}
