<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\User\Webhooks\Event\Settings\Signed\ById;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Patch extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
