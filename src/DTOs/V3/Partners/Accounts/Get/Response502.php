<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse502Errors;

final class Response502 extends DTO
{
    public ListAccountResponse502Errors $errors;
}
