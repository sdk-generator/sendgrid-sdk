<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Whitelabel\Domains\ByDomainId\Subuser;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $username;
}
