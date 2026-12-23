<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSignedEventWebhookResponse404Errors;

final class Response404 extends DTO
{
    public UpdateSignedEventWebhookResponse404Errors $errors;
}
