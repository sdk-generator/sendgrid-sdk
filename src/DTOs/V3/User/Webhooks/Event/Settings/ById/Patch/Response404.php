<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateEventWebhookResponse404Errors;

final class Response404 extends DTO
{
    public UpdateEventWebhookResponse404Errors $errors;
}
