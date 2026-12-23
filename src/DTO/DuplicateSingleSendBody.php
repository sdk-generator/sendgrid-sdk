<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class DuplicateSingleSendBody extends DTO
{
    #[Length(min: 1, max: 100)]
    public string $name;
}
