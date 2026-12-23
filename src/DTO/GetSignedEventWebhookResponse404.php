<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetSignedEventWebhookResponse404Errors;

final class GetSignedEventWebhookResponse404 extends DTO
{
    public GetSignedEventWebhookResponse404Errors $errors;
}
