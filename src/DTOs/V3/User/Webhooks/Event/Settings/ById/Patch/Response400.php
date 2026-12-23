<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateEventWebhookResponse400Errors;

final class Response400 extends DTO
{
    public UpdateEventWebhookResponse400Errors $errors;
}
