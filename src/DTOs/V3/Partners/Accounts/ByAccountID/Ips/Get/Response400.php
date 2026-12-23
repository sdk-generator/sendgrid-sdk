<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse400Errors;

final class Response400 extends DTO
{
    public ListAccountIpsResponse400Errors $errors;
}
