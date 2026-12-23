<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateEmailResponse200ResultChecksLocalPart extends DTO
{
    #[Required]
    public bool $is_suspected_role_address;
}
