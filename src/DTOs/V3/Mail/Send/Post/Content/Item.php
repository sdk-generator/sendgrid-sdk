<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\Content;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(min: 1)]
    public string $type;

    #[Required, Length(min: 1)]
    public string $value;
}
