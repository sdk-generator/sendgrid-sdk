<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetMessageByIdQuery extends QueryParams
{
    public string $subuser;
}
