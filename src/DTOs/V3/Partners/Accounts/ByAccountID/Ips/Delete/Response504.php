<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse504Errors;

final class Response504 extends DTO
{
    public RemoveAccountIpsResponse504Errors $errors;
}
