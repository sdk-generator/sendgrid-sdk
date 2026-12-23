<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse500Errors;

final class Response500 extends DTO
{
    public AddAccountIpsResponse500Errors $errors;
}
