<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailActivityStatus3;

final class EmailActivityResponseBaseProps extends DTO
{
    public string $from_email;

    public string $msg_id;

    public EmailActivityStatus3 $status;

    public string $subject;

    public string $to_email;
}
