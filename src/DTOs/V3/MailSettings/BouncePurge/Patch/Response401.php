<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse401Errors;

final class Response401 extends DTO
{
    public UpdateBouncePurgeResponse401Errors $errors;
}
