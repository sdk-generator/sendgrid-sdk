<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\CustomFields;

use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $name;

    public string $type;
}
