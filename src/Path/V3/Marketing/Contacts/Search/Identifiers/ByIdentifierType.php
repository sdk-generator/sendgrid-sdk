<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Marketing\Contacts\Search\Identifiers;

use \SDKRuntime\Request\UriParams;
use \SendGridSDK\Enums\IdentifierType1;

final class ByIdentifierType extends UriParams
{
    public IdentifierType1 $identifier_type;
}
