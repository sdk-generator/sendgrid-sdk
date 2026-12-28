<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventWebhookOauthResponseProps extends DTO
{
    public ?string $oauth_client_id;

    public ?string $oauth_token_url;
}
