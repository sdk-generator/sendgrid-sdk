<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportContactResponse500Errors;

final class Response500 extends DTO
{
    public ListExportContactResponse500Errors $errors;
}
