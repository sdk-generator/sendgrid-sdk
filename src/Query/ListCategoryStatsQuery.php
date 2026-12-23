<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ListCategoryStatsQuery extends QueryParams
{
    public string $category;

    #[Range(min: 1)]
    public int $limit;

    #[Range(min: 0)]
    public int $offset;
}
