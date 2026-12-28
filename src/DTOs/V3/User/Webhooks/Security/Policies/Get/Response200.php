<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Security\Policies\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\User\Webhooks\Security\Policies\Get\Response200\Policies;

final class Response200 extends DTO
{
    public Policies $policies;
}
