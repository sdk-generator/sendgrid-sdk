<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\SinglesendRequest\{EmailConfig, SendTo};

final class SinglesendRequest extends DTO
{
    #[Length(max: 10)]
    public Strings $categories;

    public EmailConfig $email_config;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public ?string $send_at;

    public SendTo $send_to;
}
