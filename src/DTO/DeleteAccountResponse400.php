<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse400Errors;

final class DeleteAccountResponse400 extends DTO
{
    #[Required]
    public DeleteAccountResponse400Errors $errors;
}
