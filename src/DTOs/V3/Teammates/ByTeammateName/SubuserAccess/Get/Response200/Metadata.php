<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200\Metadata\NextParams;

final class Metadata extends DTO
{
    public NextParams $next_params;
}
