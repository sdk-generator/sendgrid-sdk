<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportContactResponse400Errors;

final class GetExportContactResponse400 extends DTO
{
    public GetExportContactResponse400Errors $errors;
}
