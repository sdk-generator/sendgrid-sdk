<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse400Errors;

final class Response400 extends DTO
{
    public UpdateForwardSpamResponse400Errors $errors;
}
