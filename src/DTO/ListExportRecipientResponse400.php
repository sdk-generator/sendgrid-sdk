<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportRecipientResponse400Errors;

final class ListExportRecipientResponse400 extends DTO
{
    public ListExportRecipientResponse400Errors $errors;
}
