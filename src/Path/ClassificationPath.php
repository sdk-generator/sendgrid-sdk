<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\Enums\Classification1;

final class ClassificationPath extends UriParams
{
    #[Required]
    public Classification1 $classification;
}
