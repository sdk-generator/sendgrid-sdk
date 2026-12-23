<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportRecipientResponse500Errors;

final class ExportRecipientResponse500 extends DTO
{
    public ExportRecipientResponse500Errors $errors;
}
