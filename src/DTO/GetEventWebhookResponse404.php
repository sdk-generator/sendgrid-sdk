<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetEventWebhookResponse404Errors;

final class GetEventWebhookResponse404 extends DTO
{
    public GetEventWebhookResponse404Errors $errors;
}
