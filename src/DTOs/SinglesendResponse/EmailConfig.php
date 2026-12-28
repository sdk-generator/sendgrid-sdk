<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SinglesendResponse;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Editor1;

final class EmailConfig extends DTO
{
    public ?string $custom_unsubscribe_url;

    public string $design_id;

    public Editor1 $editor;

    public bool $generate_plain_content;

    public string $html_content;

    public ?string $ip_pool;

    public string $plain_content;

    public ?int $sender_id;

    public string $subject;

    public ?int $suppression_group_id;
}
