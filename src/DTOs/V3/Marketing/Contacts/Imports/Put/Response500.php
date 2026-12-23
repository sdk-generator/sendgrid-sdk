<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse500Errors;

final class Response500 extends DTO
{
    public ImportContactResponse500Errors $errors;
}
