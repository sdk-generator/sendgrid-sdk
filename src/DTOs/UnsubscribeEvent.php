<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{CustomArgs, EmailCategories};

final class UnsubscribeEvent extends DTO
{
    public EmailCategories $category;

    public CustomArgs $custom_args;

    #[Required, Pattern('^\\d{4}-\\d{2}-\\d{2}$')]
    public string $date;

    #[Required]
    public string $email;

    #[Wire('event')]
    public const string EVENT = 'unsubscribe';

    public string $ip;

    public string $reseller_id;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public string $sg_message_id;

    #[Required]
    public int $timestamp;

    public string $useragent;
}
