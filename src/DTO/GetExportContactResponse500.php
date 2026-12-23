<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportContactResponse500Errors;

final class GetExportContactResponse500 extends DTO
{
    public GetExportContactResponse500Errors $errors;
}
