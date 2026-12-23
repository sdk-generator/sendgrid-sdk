<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateEmailResponse200ResultChecks extends DTO
{
    #[Required]
    public ValidateEmailResponse200ResultChecksAdditional $additional;

    #[Required]
    public ValidateEmailResponse200ResultChecksDomain $domain;

    #[Required]
    public ValidateEmailResponse200ResultChecksLocalPart $local_part;
}
