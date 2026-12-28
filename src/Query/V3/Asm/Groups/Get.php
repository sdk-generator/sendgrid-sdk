<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\Asm\Groups;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $id;
}
