<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse500Errors;

final class ImportContactResponse500 extends DTO
{
    public ImportContactResponse500Errors $errors;
}
