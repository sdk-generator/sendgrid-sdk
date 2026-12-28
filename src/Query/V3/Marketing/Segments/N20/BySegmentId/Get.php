<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Segments\N20\BySegmentId;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $contacts_sample;
}
