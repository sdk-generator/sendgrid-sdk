<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class PageSizePageTokenQuery extends QueryParams
{
    public int $page_size;

    public string $page_token;
}
