<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Domains\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Results extends DTO
{
    #[Required]
    public Strings $hard_failures;

    #[Required]
    public Strings $soft_failures;
}
