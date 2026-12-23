<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetImportContactResponse500Errors;

final class GetImportContactResponse500 extends DTO
{
    public GetImportContactResponse500Errors $errors;
}
