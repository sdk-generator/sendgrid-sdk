<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post\Response200\ValidationResults;

use \SDKRuntime\Models\DTO;

final class MailCname extends DTO
{
    public ?string $reason;

    public bool $valid;
}
