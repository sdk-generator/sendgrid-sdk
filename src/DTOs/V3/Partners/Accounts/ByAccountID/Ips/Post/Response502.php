<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse502Errors;

final class Response502 extends DTO
{
    public AddAccountIpsResponse502Errors $errors;
}
