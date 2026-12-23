<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class PageSizePageTokenSummaryQuery extends QueryParams
{
    #[Range(min: 0)]
    public int $page_size;

    public string $page_token;

    public bool $summary;
}
