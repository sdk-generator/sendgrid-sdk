<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListReservedFieldResponse200ReservedFieldsItem extends DTO
{
    public string $name;

    public string $type;
}
