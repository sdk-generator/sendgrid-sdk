<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IntegrationInput;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationInput\Filters\EmailEvents;

final class Filters extends DTO
{
    #[Required]
    public EmailEvents $email_events;
}
