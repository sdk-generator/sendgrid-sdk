<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse400Errors;

final class Response400 extends DTO
{
    public AddAccountIpsResponse400Errors $errors;
}
