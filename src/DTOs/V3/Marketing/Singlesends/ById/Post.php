<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Length(min: 1, max: 100)]
    public string $name;
}
