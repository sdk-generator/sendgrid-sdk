<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse401Errors;

final class Response401 extends DTO
{
    public RemoveAccountIpsResponse401Errors $errors;
}
