<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};

final class ProcessedEvent extends DTO
{
    public int $asm_group_id;

    public EmailCategories $category;

    public CustomArgs $custom_args;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'processed';

    public OutboundIpPoolMetadata $pool;

    public int $send_at;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public string $sg_message_id;

    #[Wire('smtp-id'), Required]
    public string $smtpId;

    #[Required]
    public int $timestamp;
}
