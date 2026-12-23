<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse503Errors;

final class Response503 extends DTO
{
    public DeleteAccountResponse503Errors $errors;
}
