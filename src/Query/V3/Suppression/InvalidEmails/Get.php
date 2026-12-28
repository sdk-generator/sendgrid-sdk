<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Suppression\InvalidEmails;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $email;

    public int $end_time;

    #[Range(min: 1, max: 500)]
    public int $limit;

    #[Range(min: 0)]
    public int $offset;

    public int $start_time;
}
