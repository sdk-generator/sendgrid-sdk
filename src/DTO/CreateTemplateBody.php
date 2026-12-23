<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Generation;

final class CreateTemplateBody extends DTO
{
    public Generation $generation;

    #[Required, Length(max: 100)]
    public string $name;
}
