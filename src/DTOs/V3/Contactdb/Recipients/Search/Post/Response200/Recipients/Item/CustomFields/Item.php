<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Recipients\Search\Post\Response200\Recipients\Item\CustomFields;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $id;

    public string $name;

    public string $type;

    public int|string $value;
}
