<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Subusers\BySubuserName\WebsiteAccess;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public bool $disabled;
}
