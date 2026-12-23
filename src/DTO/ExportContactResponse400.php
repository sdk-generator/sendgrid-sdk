<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportContactResponse400Errors;

final class ExportContactResponse400 extends DTO
{
    public ExportContactResponse400Errors $errors;
}
