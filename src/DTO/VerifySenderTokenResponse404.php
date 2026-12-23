<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifySenderTokenResponse404Errors;

final class VerifySenderTokenResponse404 extends DTO
{
    #[Required]
    public VerifySenderTokenResponse404Errors $errors;
}
