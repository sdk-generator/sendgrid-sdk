<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse403Errors;

final class Response403 extends DTO
{
    public UpdateBouncePurgeResponse403Errors $errors;
}
