<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateIpBody extends DTO
{
    public bool $is_auto_warmup;

    public bool $is_enabled;

    public bool $is_parent_assigned;
}
