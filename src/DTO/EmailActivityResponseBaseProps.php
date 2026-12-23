<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailActivityStatus;

final class EmailActivityResponseBaseProps extends DTO
{
    public string $from_email;

    public string $msg_id;

    public EmailActivityStatus $status;

    public string $subject;

    public string $to_email;
}
