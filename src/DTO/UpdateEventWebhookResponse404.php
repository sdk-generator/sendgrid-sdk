<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateEventWebhookResponse404Errors;

final class UpdateEventWebhookResponse404 extends DTO
{
    public UpdateEventWebhookResponse404Errors $errors;
}
