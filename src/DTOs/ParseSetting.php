<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ParseSetting extends DTO
{
    public string $hostname;

    public bool $send_raw;

    public bool $spam_check;

    public string $url;
}
