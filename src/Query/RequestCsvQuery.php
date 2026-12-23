<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class RequestCsvQuery extends QueryParams
{
    public string $query;
}
