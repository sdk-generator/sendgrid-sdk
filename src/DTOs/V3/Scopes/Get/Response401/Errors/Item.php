<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Scopes\Get\Response401\Errors;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ?string $field;

    #[Required]
    public string $message;
}
