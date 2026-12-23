<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse504Errors;

final class Response504 extends DTO
{
    public ListAccountResponse504Errors $errors;
}
