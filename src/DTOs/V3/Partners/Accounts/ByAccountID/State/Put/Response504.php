<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse504Errors;

final class Response504 extends DTO
{
    public UpdateAccountStateResponse504Errors $errors;
}
