<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Items, Length, Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\SinglesendRequest\{EmailConfig, SendTo};

#[Schema('{"properties":{"categories":{"uniqueItems":true}}}')]
final class SinglesendRequest extends DTO
{
    #[Items(max: 10)]
    public Strings $categories;

    public EmailConfig $email_config;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public ?string $send_at;

    public SendTo $send_to;
}
