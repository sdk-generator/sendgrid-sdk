<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class DeleteSecurityPolicyQuery extends QueryParams
{
    public bool $force;
}
