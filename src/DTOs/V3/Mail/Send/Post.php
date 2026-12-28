<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{MailToArray, Strings};
use \SendGridSDK\Collections\V3\Mail\Send\Post\{Attachments, Content, Personalizations};
use \SendGridSDK\DTOs\{MailFrom, MailTo};
use \SendGridSDK\DTOs\V3\Mail\Send\Post\{Asm, MailSettings, TrackingSettings};

final class Post extends DTO
{
    public Asm $asm;

    public Attachments $attachments;

    public string $batch_id;

    #[Length(max: 10)]
    public Strings $categories;

    public Content $content;

    public string $custom_args;

    #[Required]
    public MailFrom $from;

    public stdClass $headers;

    #[Length(min: 2, max: 64)]
    public string $ip_pool_name;

    public MailSettings $mail_settings;

    #[Required, Length(max: 1000)]
    public Personalizations $personalizations;

    public MailTo $reply_to;

    #[Length(max: 1000)]
    public MailToArray $reply_to_list;

    public int $send_at;

    #[Length(min: 1)]
    public string $subject;

    public string $template_id;

    public TrackingSettings $tracking_settings;
}
