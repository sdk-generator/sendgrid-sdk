<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Whitelabel\Links;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $limit;
}
