<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\ByVersionId;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
