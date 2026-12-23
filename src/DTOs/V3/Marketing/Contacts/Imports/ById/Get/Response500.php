<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetImportContactResponse500Errors;

final class Response500 extends DTO
{
    public GetImportContactResponse500Errors $errors;
}
