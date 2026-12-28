<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Singlesends;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page_size;

    public string $page_token;
}
