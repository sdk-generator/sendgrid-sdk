<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportRecipientResponse500Errors;

final class ListExportRecipientResponse500 extends DTO
{
    public ListExportRecipientResponse500Errors $errors;
}
