<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateEventWebhookResponse400Errors;

final class UpdateEventWebhookResponse400 extends DTO
{
    public UpdateEventWebhookResponse400Errors $errors;
}
