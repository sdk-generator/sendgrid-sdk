<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ValidateEmailResponse200 extends DTO
{
    #[Required]
    public ValidateEmailResponse200Result $result;
}
