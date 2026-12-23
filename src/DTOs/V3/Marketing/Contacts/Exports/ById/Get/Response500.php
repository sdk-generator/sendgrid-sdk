<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportContactResponse500Errors;

final class Response500 extends DTO
{
    public GetExportContactResponse500Errors $errors;
}
