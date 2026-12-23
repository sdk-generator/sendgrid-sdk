<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Items, Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{
    SendMailBodyPersonalizationsItemBcc, SendMailBodyPersonalizationsItemCc, SendMailBodyPersonalizationsItemTo,
    StringMap
};

#[Schema('{"properties":{"custom_args":{"maxProperties":10000}}}')]
final class SendMailBodyPersonalizationsItem extends DTO
{
    #[Items(max: 1000)]
    public SendMailBodyPersonalizationsItemBcc $bcc;

    #[Items(max: 1000)]
    public SendMailBodyPersonalizationsItemCc $cc;

    public stdClass $custom_args;

    public stdClass $dynamic_template_data;

    public MailFrom $from;

    public stdClass $headers;

    public int $send_at;

    #[Length(min: 1)]
    public string $subject;

    public StringMap $substitutions;

    #[Required]
    public SendMailBodyPersonalizationsItemTo $to;
}
