<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse503Errors;

final class Response503 extends DTO
{
    public ListAccountIpsResponse503Errors $errors;
}
