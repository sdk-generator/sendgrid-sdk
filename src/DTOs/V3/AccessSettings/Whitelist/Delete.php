<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integers;

final class Delete extends DTO
{
    public Integers $ids;
}
