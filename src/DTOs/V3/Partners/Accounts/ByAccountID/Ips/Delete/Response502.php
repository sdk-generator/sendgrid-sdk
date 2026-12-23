<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse502Errors;

final class Response502 extends DTO
{
    public RemoveAccountIpsResponse502Errors $errors;
}
