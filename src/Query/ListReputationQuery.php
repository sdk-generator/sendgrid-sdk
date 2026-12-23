<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListReputationQuery extends QueryParams
{
    public string $usernames;
}
