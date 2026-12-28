<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\Personalizations;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{MailToArray, StringMap};
use \SendGridSDK\DTOs\MailFrom;

final class Item extends DTO
{
    #[Length(max: 1000)]
    public MailToArray $bcc;

    #[Length(max: 1000)]
    public MailToArray $cc;

    #[Length(max: 10000)]
    public stdClass $custom_args;

    public stdClass $dynamic_template_data;

    public MailFrom $from;

    public stdClass $headers;

    public int $send_at;

    #[Length(min: 1)]
    public string $subject;

    #[Length(max: 10000)]
    public StringMap $substitutions;

    #[Required]
    public MailToArray $to;
}
