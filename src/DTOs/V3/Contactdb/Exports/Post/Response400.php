<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportRecipientResponse400Errors;

final class Response400 extends DTO
{
    public ExportRecipientResponse400Errors $errors;
}
