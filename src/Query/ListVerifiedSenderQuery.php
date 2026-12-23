<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListVerifiedSenderQuery extends QueryParams
{
    public int $id;

    public float $lastSeenID;

    public float $limit;
}
