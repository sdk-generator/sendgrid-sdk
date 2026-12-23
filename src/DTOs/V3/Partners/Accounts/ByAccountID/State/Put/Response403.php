<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse403Errors;

final class Response403 extends DTO
{
    public UpdateAccountStateResponse403Errors $errors;
}
