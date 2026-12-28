<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\VerifiedSenders;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $id;

    public float $lastSeenID;

    public float $limit;
}
