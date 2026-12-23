<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateEmailResponse200ResultChecksAdditional extends DTO
{
    #[Required]
    public bool $has_known_bounces;

    #[Required]
    public bool $has_suspected_bounces;
}
