<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse403Errors;

final class Response403 extends DTO
{
    public ListAccountResponse403Errors $errors;
}
