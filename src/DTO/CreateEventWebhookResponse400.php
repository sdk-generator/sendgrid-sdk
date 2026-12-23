<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateEventWebhookResponse400Errors;

final class CreateEventWebhookResponse400 extends DTO
{
    public CreateEventWebhookResponse400Errors $errors;
}
