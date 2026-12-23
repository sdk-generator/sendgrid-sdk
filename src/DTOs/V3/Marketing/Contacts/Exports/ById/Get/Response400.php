<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportContactResponse400Errors;

final class Response400 extends DTO
{
    public GetExportContactResponse400Errors $errors;
}
