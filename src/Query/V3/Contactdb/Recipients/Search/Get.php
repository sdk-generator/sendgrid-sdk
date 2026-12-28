<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Contactdb\Recipients\Search;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('{field_name}')]
    public string $Field_name;
}
