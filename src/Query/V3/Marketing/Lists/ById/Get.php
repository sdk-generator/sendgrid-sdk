<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Lists\ById;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $contact_sample;
}
