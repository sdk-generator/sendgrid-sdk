<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Suppression\Bounces\Classifications\ByClassification;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $end_date;

    public string $start_date;
}
