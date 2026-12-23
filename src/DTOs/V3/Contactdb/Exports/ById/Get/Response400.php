<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetExportRecipientResponse400Errors;

final class Response400 extends DTO
{
    public GetExportRecipientResponse400Errors $errors;
}
