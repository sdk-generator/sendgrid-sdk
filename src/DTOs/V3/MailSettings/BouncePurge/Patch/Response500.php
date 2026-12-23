<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse500Errors;

final class Response500 extends DTO
{
    public UpdateBouncePurgeResponse500Errors $errors;
}
