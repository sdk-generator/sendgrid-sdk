<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integers;

final class DeleteAllowedIpsBody extends DTO
{
    public Integers $ids;
}
