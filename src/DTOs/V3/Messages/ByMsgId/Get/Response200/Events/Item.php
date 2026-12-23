<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\ByMsgId\Get\Response200\Events;

use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\{EmailActivityBounceType, EventName};

final class Item extends DTO
{
    #[Range(min: 1, max: 10)]
    public int $attempt_num;

    #[Required]
    public EmailActivityBounceType $bounce_type;

    #[Required]
    public EventName $event_name;

    #[Required]
    public string $http_user_agent;

    #[Required]
    public string $mx_server;

    #[Required]
    public string $processed;

    #[Length(max: 1024)]
    public string $reason;

    #[Pattern('^((http[s]?|ftp):\\/)?\\/?([^:\\/\\s]+)((\\/\\w+)*\\/)([\\w\\-\\.]+[^#?\\s]+)(.*)?(#[\\w\\-]+)?$')]
    public string $url;
}
