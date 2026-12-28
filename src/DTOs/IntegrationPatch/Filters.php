<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IntegrationPatch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationPatch\Filters\EmailEvents;

final class Filters extends DTO
{
    public EmailEvents $email_events;
}
