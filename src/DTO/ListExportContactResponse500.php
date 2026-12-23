<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportContactResponse500Errors;

final class ListExportContactResponse500 extends DTO
{
    public ListExportContactResponse500Errors $errors;
}
