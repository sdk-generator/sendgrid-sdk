<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportContactResponse400Errors;

final class Response400 extends DTO
{
    public ListExportContactResponse400Errors $errors;
}
