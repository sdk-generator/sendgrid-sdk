<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};
use \SendGridSDK\Enums\EngagementUrlContentType;

final class OpenEvent extends DTO
{
    public int $asm_group_id;

    public EmailCategories $category;

    public CustomArgs $custom_args;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'open';

    public string $ip;

    public EngagementUrlContentType $sg_content_type;

    #[Required]
    public string $sg_event_id;

    public true $sg_machine_open;

    #[Required]
    public string $sg_message_id;

    #[Required]
    public int $timestamp;

    public string $url;

    public string $useragent;
}
