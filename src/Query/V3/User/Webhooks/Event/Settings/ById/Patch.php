<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\User\Webhooks\Event\Settings\ById;

use \SDKRuntime\Request\QueryParams;

final class Patch extends QueryParams
{
    public string $include;
}
