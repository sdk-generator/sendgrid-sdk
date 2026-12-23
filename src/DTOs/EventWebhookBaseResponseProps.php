<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventWebhookBaseResponseProps extends DTO
{
    public bool $account_status_change;

    public bool $bounce;

    public bool $click;

    public bool $deferred;

    public bool $delivered;

    public bool $dropped;

    public bool $enabled;

    public ?string $friendly_name;

    public bool $group_resubscribe;

    public bool $group_unsubscribe;

    public string $id;

    public bool $open;

    public bool $processed;

    public bool $spam_report;

    public bool $unsubscribe;

    public string $url;
}
