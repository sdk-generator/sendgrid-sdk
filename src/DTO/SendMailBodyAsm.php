<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integers;

final class SendMailBodyAsm extends DTO
{
    #[Required]
    public int $group_id;

    #[Items(max: 25)]
    public Integers $groups_to_display;
}
