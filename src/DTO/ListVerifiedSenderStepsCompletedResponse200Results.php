<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListVerifiedSenderStepsCompletedResponse200Results extends DTO
{
    public bool $domain_verified;

    public bool $sender_verified;
}
