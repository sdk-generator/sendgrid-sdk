<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EmailDnsRecordResponse400 extends DTO
{
    public EmailDnsRecordResponse400Errors $errors;
}
