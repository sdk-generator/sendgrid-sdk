<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportRecipientResponse500Errors;

final class GetExportRecipientResponse500 extends DTO
{
    public GetExportRecipientResponse500Errors $errors;
}
