<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteContactResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public DeleteContactResponse400Errors $errors;
}
