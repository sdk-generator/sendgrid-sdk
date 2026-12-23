<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportContactResponse500Errors;

final class ExportContactResponse500 extends DTO
{
    public ExportContactResponse500Errors $errors;
}
