<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse404Errors;

final class Response404 extends DTO
{
    public AddAccountIpsResponse404Errors $errors;
}
