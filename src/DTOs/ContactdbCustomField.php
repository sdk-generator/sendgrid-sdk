<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\LmcContactdbType;

final class ContactdbCustomField extends DTO
{
    public string $name;

    public LmcContactdbType $type;
}
