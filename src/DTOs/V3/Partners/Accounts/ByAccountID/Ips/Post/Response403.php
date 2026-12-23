<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse403Errors;

final class Response403 extends DTO
{
    public AddAccountIpsResponse403Errors $errors;
}
