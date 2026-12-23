<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class EndDateStartDateQuery extends QueryParams
{
    public string $end_date;

    public string $start_date;
}
