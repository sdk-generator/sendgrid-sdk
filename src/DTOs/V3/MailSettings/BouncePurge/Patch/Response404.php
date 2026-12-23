<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\BouncePurge\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateBouncePurgeResponse404Errors;

final class Response404 extends DTO
{
    public UpdateBouncePurgeResponse404Errors $errors;
}
