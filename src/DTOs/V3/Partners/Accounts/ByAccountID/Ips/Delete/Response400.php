<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse400Errors;

final class Response400 extends DTO
{
    public RemoveAccountIpsResponse400Errors $errors;
}
