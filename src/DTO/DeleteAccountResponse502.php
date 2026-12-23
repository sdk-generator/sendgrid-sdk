<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse502Errors;

final class DeleteAccountResponse502 extends DTO
{
    public DeleteAccountResponse502Errors $errors;
}
