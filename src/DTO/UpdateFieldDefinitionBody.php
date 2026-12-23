<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFieldDefinitionBody extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $name;
}
