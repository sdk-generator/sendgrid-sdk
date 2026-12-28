<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RecipientsErrorArray;

final class Response400 extends DTO
{
    public RecipientsErrorArray $errors;
}
