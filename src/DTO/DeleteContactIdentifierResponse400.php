<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteContactIdentifierResponse400Errors;

final class DeleteContactIdentifierResponse400 extends DTO
{
    #[Required]
    public DeleteContactIdentifierResponse400Errors $errors;
}
