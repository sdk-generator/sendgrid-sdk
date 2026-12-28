<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Subusers\Reputations;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $usernames;
}
