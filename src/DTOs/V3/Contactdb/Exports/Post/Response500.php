<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ExportRecipientResponse500Errors;

final class Response500 extends DTO
{
    public ExportRecipientResponse500Errors $errors;
}
