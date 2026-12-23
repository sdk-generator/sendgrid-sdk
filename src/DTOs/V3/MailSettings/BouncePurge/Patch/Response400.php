<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse400Errors;

final class Response400 extends DTO
{
    public UpdateBouncePurgeResponse400Errors $errors;
}
