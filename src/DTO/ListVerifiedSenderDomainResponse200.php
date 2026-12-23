<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListVerifiedSenderDomainResponse200 extends DTO
{
    #[Required]
    public ListVerifiedSenderDomainResponse200Results $results;
}
