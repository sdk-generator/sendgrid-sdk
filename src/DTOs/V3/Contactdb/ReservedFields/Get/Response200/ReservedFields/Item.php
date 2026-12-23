<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\ReservedFields\Get\Response200\ReservedFields;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $name;

    public string $type;
}
