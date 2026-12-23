<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifySenderTokenResponse500Errors;

final class VerifySenderTokenResponse500 extends DTO
{
    public VerifySenderTokenResponse500Errors $errors;
}
