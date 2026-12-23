<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse500Errors;

final class Response500 extends DTO
{
    public ListAccountIpsResponse500Errors $errors;
}
