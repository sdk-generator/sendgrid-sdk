<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateEventWebhookResponse400Errors;

final class Response400 extends DTO
{
    public CreateEventWebhookResponse400Errors $errors;
}
