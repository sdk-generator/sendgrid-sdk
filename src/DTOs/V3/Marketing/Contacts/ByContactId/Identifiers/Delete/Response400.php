<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteContactIdentifierResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public DeleteContactIdentifierResponse400Errors $errors;
}
