<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportRecipientResponse400Errors;

final class GetExportRecipientResponse400 extends DTO
{
    public GetExportRecipientResponse400Errors $errors;
}
