<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Sso\Integrations\ById;

use \SDKRuntime\Request\QueryParams;

final class Patch extends QueryParams
{
    public bool $si;
}
