<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class CreateGlobalSuppressionResponse201 extends DTO
{
    #[Required]
    public Strings $recipient_emails;
}
