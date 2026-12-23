<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse401Errors;

final class DeleteAccountResponse401 extends DTO
{
    public DeleteAccountResponse401Errors $errors;
}
