<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse504Errors;

final class DeleteAccountResponse504 extends DTO
{
    public DeleteAccountResponse504Errors $errors;
}
