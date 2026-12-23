<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send;

use \stdClass;
use \SDKRuntime\Attributes\{Items, Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{
    SendMailBodyAttachments, SendMailBodyContent, SendMailBodyPersonalizations, SendMailBodyReplyToList, Strings
};
use \SendGridSDK\DTOs\{MailFrom, MailTo};
use \SendGridSDK\DTOs\V3\Mail\Send\Post\{Asm, MailSettings, TrackingSettings};

#[Schema('{"properties":{"categories":{"uniqueItems":true},"personalizations":{"uniqueItems":false},"reply_to_list":{"uniqueItems":true}}}')]
final class Post extends DTO
{
    public Asm $asm;

    public SendMailBodyAttachments $attachments;

    public string $batch_id;

    #[Items(max: 10)]
    public Strings $categories;

    public SendMailBodyContent $content;

    public string $custom_args;

    #[Required]
    public MailFrom $from;

    public stdClass $headers;

    #[Length(min: 2, max: 64)]
    public string $ip_pool_name;

    public MailSettings $mail_settings;

    #[Required, Items(max: 1000)]
    public SendMailBodyPersonalizations $personalizations;

    public MailTo $reply_to;

    #[Items(max: 1000)]
    public SendMailBodyReplyToList $reply_to_list;

    public int $send_at;

    #[Length(min: 1)]
    public string $subject;

    public string $template_id;

    public TrackingSettings $tracking_settings;
}
