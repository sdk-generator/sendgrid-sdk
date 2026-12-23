<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse504Errors;

final class Response504 extends DTO
{
    public ListAccountIpsResponse504Errors $errors;
}
