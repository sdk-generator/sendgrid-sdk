<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ListVerifiedSenderDomainResponse200Results extends DTO
{
    #[Required]
    public Strings $hard_failures;

    #[Required]
    public Strings $soft_failures;
}
