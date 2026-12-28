<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Subusers\BySubuserName\Credits\Remaining;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    #[Required]
    public int $allocation_update;
}
