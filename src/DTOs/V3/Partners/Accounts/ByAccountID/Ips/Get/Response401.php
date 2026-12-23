<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse401Errors;

final class Response401 extends DTO
{
    public ListAccountIpsResponse401Errors $errors;
}
