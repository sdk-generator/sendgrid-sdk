<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};
use \SendGridSDK\Enums\Event4;

final class DroppedEvent extends DTO
{
    public int $asm_group_id;

    public EmailCategories $category;

    public CustomArgs $custom_args;

    #[Required]
    public string $email;

    #[Required]
    public Event4 $event;

    public string $message;

    public OutboundIpPoolMetadata $pool;

    #[Required]
    public string $reason;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public string $sg_message_id;

    #[Wire('smtp-id'), Required]
    public string $smtpId;

    #[Required]
    public int $timestamp;
}
