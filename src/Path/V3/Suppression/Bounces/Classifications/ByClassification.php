<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Suppression\Bounces\Classifications;

use \SDKRuntime\Request\UriParams;
use \SendGridSDK\Enums\Classification1;

final class ByClassification extends UriParams
{
    public Classification1 $classification;
}
