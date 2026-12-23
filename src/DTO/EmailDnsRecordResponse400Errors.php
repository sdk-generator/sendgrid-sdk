<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EmailDnsRecordResponse400Errors extends DTO
{
    public string $error;

    public string $field;
}
