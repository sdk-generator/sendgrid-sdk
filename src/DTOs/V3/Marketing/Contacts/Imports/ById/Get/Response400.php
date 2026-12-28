<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\ContactsError;

final class Response400 extends DTO
{
    public ContactsError $errors;
}
