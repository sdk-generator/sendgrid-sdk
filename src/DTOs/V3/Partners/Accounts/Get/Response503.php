<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse503Errors;

final class Response503 extends DTO
{
    public ListAccountResponse503Errors $errors;
}
