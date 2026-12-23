<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteContactResponse400Errors;

final class DeleteContactResponse400 extends DTO
{
    #[Required]
    public DeleteContactResponse400Errors $errors;
}
