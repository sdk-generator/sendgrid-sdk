<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse404Errors;

final class DeleteAccountResponse404 extends DTO
{
    public DeleteAccountResponse404Errors $errors;
}
