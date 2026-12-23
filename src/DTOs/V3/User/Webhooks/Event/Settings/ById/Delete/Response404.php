<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteEventWebhookResponse404Errors;

final class Response404 extends DTO
{
    public DeleteEventWebhookResponse404Errors $errors;
}
