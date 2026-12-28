<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\ByContactId\Identifiers\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Marketing\Contacts\ByContactId\Identifiers\Delete\Response400\Errors;

final class Response400 extends DTO
{
    #[Required]
    public Errors $errors;
}
