<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{EmailLogsGetMessageByIdResponseEvents, StringMap, Strings};
use \SendGridSDK\Enums\EmailLogsMessageStatus;

final class EmailLogsGetMessageByIdResponse extends DTO
{
    #[Required, Pattern('^$|^[A-Za-z0-9_-]+'), Length(max: 50)]
    public string $api_key_id;

    public int $asm_group_id;

    public Strings $category;

    #[Required]
    public string $client_ip;

    public StringMap $custom_args;

    #[Required, Items(max: 100)]
    public EmailLogsGetMessageByIdResponseEvents $events;

    #[Required]
    public string $from_email;

    public int $marketing_campaign_id;

    public string $marketing_campaign_name;

    public int $marketing_campaign_split_id;

    public string $marketing_campaign_version;

    public string $outbound_ip;

    public string $outbound_ip_type;

    #[Required]
    public string $sg_message_id;

    #[Required]
    public EmailLogsMessageStatus $status;

    #[Required]
    public string $subject;

    #[Pattern('^$|^[A-Za-z0-9]+'), Length(max: 64)]
    public string $teammate;

    public string $template_id;

    #[Required]
    public string $to_email;
}
