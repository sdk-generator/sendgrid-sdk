<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse502Errors;

final class Response502 extends DTO
{
    public ListAccountIpsResponse502Errors $errors;
}
