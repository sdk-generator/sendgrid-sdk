<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    #[Required]
    public Strings $subusers;
}
