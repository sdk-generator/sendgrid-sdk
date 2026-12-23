<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportRecipientResponse500Errors;

final class Response500 extends DTO
{
    public ListExportRecipientResponse500Errors $errors;
}
