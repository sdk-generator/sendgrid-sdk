<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\StepsCompleted\Get\Response200;

use \SDKRuntime\Models\DTO;

final class Results extends DTO
{
    public bool $domain_verified;

    public bool $sender_verified;
}
