<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateEventWebhookResponse400ErrorsItem extends DTO
{
    public string $id;

    public string $message;

    public string $url;
}
