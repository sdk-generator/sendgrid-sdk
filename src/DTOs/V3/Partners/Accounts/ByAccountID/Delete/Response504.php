<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse504Errors;

final class Response504 extends DTO
{
    public DeleteAccountResponse504Errors $errors;
}
