<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\PartnerSettings;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $limit;

    #[Range(min: 0)]
    public int $offset;
}
