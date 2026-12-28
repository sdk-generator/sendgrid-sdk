<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Contactdb\Segments\BySegmentId\Recipients;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page;

    public int $page_size;
}
