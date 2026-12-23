<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Editor;

final class DesignDuplicateInput extends DTO
{
    public Editor $editor;

    public string $name;
}
