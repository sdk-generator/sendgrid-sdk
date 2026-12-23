<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse502Errors;

final class Response502 extends DTO
{
    public UpdateAccountStateResponse502Errors $errors;
}
