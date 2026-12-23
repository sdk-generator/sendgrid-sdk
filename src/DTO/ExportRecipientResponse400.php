<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportRecipientResponse400Errors;

final class ExportRecipientResponse400 extends DTO
{
    public ExportRecipientResponse400Errors $errors;
}
