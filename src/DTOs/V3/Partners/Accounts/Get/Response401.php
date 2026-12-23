<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse401Errors;

final class Response401 extends DTO
{
    public ListAccountResponse401Errors $errors;
}
