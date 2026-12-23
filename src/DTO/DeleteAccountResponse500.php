<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse500Errors;

final class DeleteAccountResponse500 extends DTO
{
    public DeleteAccountResponse500Errors $errors;
}
