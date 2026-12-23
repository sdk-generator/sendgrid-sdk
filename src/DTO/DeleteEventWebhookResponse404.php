<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteEventWebhookResponse404Errors;

final class DeleteEventWebhookResponse404 extends DTO
{
    public DeleteEventWebhookResponse404Errors $errors;
}
