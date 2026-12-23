<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};

final class GroupResubscribeEvent extends DTO
{
    public int $asm_group_id;

    public EmailCategories $category;

    public CustomArgs $custom_args;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'group_resubscribe';

    public string $ip;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public string $sg_message_id;

    #[Required]
    public int $timestamp;

    public string $useragent;
}
