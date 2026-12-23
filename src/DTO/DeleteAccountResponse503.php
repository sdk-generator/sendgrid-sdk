<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse503Errors;

final class DeleteAccountResponse503 extends DTO
{
    public DeleteAccountResponse503Errors $errors;
}
