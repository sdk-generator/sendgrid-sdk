<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse403Errors;

final class DeleteAccountResponse403 extends DTO
{
    public DeleteAccountResponse403Errors $errors;
}
