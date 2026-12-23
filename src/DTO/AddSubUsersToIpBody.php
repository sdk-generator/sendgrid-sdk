<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AddSubUsersToIpBody extends DTO
{
    #[Required]
    public Strings $subusers;
}
