<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Templates;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Generation;

final class Post extends DTO
{
    public Generation $generation;

    #[Required, Length(max: 100)]
    public string $name;
}
