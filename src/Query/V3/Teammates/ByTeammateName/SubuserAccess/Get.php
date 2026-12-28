<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Teammates\ByTeammateName\SubuserAccess;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $after_subuser_id;

    public int $limit;

    public string $username;
}
