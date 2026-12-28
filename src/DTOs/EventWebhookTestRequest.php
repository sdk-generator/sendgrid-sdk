<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWebhookTestRequest extends DTO
{
    public string $id;

    public ?string $oauth_client_id;

    public ?string $oauth_client_secret;

    public ?string $oauth_token_url;

    #[Required]
    public string $url;
}
