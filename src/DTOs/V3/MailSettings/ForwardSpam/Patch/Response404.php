<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse404Errors;

final class Response404 extends DTO
{
    public UpdateForwardSpamResponse404Errors $errors;
}
