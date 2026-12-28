<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\SendIps\Ips\ByIp\Subusers;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $after_key;

    #[Range(max: 100)]
    public int $limit;
}
