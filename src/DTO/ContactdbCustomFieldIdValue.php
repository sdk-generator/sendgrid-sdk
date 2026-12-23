<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\LmcContactdbType;

final class ContactdbCustomFieldIdValue extends DTO
{
    public float $id;

    public string $name;

    public LmcContactdbType $type;

    public ?string $value;
}
