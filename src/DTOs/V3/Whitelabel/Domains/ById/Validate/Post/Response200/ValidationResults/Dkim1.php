<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post\Response200\ValidationResults;

use \SDKRuntime\Models\DTO;

final class Dkim1 extends DTO
{
    public ?string $reason;

    public bool $valid;
}
