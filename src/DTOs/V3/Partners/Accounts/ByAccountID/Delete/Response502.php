<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse502Errors;

final class Response502 extends DTO
{
    public DeleteAccountResponse502Errors $errors;
}
