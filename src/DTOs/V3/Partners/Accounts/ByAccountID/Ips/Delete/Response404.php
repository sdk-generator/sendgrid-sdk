<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse404Errors;

final class Response404 extends DTO
{
    public RemoveAccountIpsResponse404Errors $errors;
}
