<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListStatusResponse200StatusItem extends DTO
{
    public string $id;

    public string $value;
}
