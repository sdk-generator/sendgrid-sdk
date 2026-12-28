<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Marketing\Lists\ById;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public bool $delete_contacts;
}
