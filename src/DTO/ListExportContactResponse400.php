<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportContactResponse400Errors;

final class ListExportContactResponse400 extends DTO
{
    public ListExportContactResponse400Errors $errors;
}
