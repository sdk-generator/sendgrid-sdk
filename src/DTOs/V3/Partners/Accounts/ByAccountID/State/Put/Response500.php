<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse500Errors;

final class Response500 extends DTO
{
    public UpdateAccountStateResponse500Errors $errors;
}
