<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse401Errors;

final class Response401 extends DTO
{
    public UpdateAccountStateResponse401Errors $errors;
}
