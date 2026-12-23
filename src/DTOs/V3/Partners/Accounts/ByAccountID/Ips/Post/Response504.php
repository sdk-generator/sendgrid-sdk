<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse504Errors;

final class Response504 extends DTO
{
    public AddAccountIpsResponse504Errors $errors;
}
