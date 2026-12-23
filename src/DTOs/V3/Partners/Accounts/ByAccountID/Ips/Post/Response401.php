<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse401Errors;

final class Response401 extends DTO
{
    public AddAccountIpsResponse401Errors $errors;
}
