<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse500Errors;

final class Response500 extends DTO
{
    public DeleteAccountResponse500Errors $errors;
}
