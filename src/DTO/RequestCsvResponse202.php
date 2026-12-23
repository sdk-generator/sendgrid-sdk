<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailActivityStatus2;

final class RequestCsvResponse202 extends DTO
{
    public string $message;

    public EmailActivityStatus2 $status;
}
