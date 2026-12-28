<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailLogsMessageStatus;

final class EmailLogsMessage extends DTO
{
    #[Required]
    public string $from_email;

    public string $reason;

    #[Required]
    public string $sg_message_id;

    #[Required]
    public string $sg_message_id_created_at;

    #[Required]
    public EmailLogsMessageStatus $status;

    #[Required]
    public string $subject;

    #[Required]
    public string $to_email;
}
