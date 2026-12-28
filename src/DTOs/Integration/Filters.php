<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\Integration;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Integration\Filters\EmailEvents;

final class Filters extends DTO
{
    public EmailEvents $email_events;
}
