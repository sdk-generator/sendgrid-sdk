<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse403Errors;

final class Response403 extends DTO
{
    public ListAccountIpsResponse403Errors $errors;
}
