<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetEventWebhookResponse404Errors;

final class Response404 extends DTO
{
    public GetEventWebhookResponse404Errors $errors;
}
