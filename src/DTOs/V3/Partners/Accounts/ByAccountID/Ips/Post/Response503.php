<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse503Errors;

final class Response503 extends DTO
{
    public AddAccountIpsResponse503Errors $errors;
}
