<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse404Errors;

final class Response404 extends DTO
{
    public ListAccountIpsResponse404Errors $errors;
}
