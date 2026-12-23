<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListScopeResponse401ErrorsItem extends DTO
{
    public ?string $field;

    #[Required]
    public string $message;
}
