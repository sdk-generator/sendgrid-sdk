<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Get\Response200\Result\Item\Segments;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $ID;

    public string $Name;
}
