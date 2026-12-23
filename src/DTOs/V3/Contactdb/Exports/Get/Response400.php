<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListExportRecipientResponse400Errors;

final class Response400 extends DTO
{
    public ListExportRecipientResponse400Errors $errors;
}
