<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\User\Webhooks\Security\Policies\ById;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public bool $force;
}
