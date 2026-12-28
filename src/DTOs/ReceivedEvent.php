<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegerMap;

final class ReceivedEvent extends DTO
{
    #[Pattern('^$|^[A-Za-z0-9_-]+$'), Length(max: 50)]
    public string $api_key_id;

    public string $api_version;

    #[Required]
    public string $client_ip;

    #[Wire('event')]
    public const string EVENT = 'received';

    #[Required]
    public string $protocol;

    #[Required]
    public int $recipient_count;

    #[Required]
    public string $recv_msgid;

    public string $reseller_id;

    #[Required]
    public string $sg_event_id;

    #[Required]
    public int $size;

    #[Required]
    public int $timestamp;

    public string $useragent;

    public IntegerMap $v3_payload_details;
}
