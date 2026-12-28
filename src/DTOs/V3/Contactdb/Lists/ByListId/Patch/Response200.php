<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Lists\ByListId\Patch;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $id;

    public string $name;

    public int $recipient_count;
}
