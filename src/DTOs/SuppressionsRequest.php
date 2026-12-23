<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class SuppressionsRequest extends DTO
{
    #[Required]
    public Strings $recipient_emails;
}
