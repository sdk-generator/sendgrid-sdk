<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSignedEventWebhookResponse404Errors;

final class UpdateSignedEventWebhookResponse404 extends DTO
{
    public UpdateSignedEventWebhookResponse404Errors $errors;
}
