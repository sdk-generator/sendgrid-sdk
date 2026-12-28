<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ContactsErrorArray;

final class Response404 extends DTO
{
    #[Required]
    public ContactsErrorArray $errors;
}
