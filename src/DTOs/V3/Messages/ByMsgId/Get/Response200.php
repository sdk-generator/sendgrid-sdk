<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\ByMsgId\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\Messages\ByMsgId\Get\Response200\Events;
use \SendGridSDK\Enums\{EmailActivityStatus3, OutboundIpType};

final class Response200 extends DTO
{
    #[Required, Pattern('^[A-Za-z0-9]+'), Length(min: 3, max: 50)]
    public string $api_key_id;

    #[Required, Range(min: 1)]
    public int $asm_group_id;

    #[Required]
    public Strings $categories;

    #[Required]
    public Events $events;

    public string $from_email;

    public string $msg_id;

    #[Required]
    public string $originating_ip;

    #[Required]
    public string $outbound_ip;

    #[Required]
    public OutboundIpType $outbound_ip_type;

    public EmailActivityStatus3 $status;

    public string $subject;

    #[Required, Pattern('^$|^[A-Za-z0-9]+'), Length(min: 0, max: 64)]
    public string $teammate;

    #[Required]
    public string $template_id;

    public string $to_email;

    #[Required]
    public string $unique_args;
}
