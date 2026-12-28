<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWebhookRequest extends DTO
{
    public bool $bounce;

    public bool $click;

    public bool $deferred;

    public bool $delivered;

    public bool $dropped;

    public bool $enabled;

    public ?string $friendly_name;

    public bool $group_resubscribe;

    public bool $group_unsubscribe;

    public ?string $oauth_client_id;

    public ?string $oauth_client_secret;

    public ?string $oauth_token_url;

    public bool $open;

    public bool $processed;

    public bool $spam_report;

    public bool $unsubscribe;

    #[Required]
    public string $url;
}
