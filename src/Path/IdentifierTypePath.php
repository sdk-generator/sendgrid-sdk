<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\Enums\IdentifierType1;

final class IdentifierTypePath extends UriParams
{
    #[Required]
    public IdentifierType1 $identifier_type;
}
