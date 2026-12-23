<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse503Errors;

final class Response503 extends DTO
{
    public RemoveAccountIpsResponse503Errors $errors;
}
