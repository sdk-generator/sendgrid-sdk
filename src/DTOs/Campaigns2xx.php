<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{Integers, Strings};
use \SendGridSDK\Enums\Editor;

final class Campaigns2xx extends DTO
{
    public ?Strings $categories;

    public ?string $custom_unsubscribe_url;

    public Editor $editor;

    public ?string $html_content;

    public int $id;

    public ?string $ip_pool;

    public ?Integers $list_ids;

    public ?string $plain_content;

    public ?Integers $segment_ids;

    public ?int $sender_id;

    #[Required]
    public string $status;

    public ?string $subject;

    public ?int $suppression_group_id;

    #[Required]
    public string $title;
}
