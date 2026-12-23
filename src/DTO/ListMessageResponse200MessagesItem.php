<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailActivityStatus;

final class ListMessageResponse200MessagesItem extends DTO
{
    #[Required]
    public int $clicks_count;

    #[Required]
    public string $from_email;

    #[Required]
    public string $last_event_time;

    #[Required]
    public string $msg_id;

    #[Required]
    public int $opens_count;

    #[Required]
    public EmailActivityStatus $status;

    #[Required]
    public string $subject;

    #[Required]
    public string $to_email;
}
