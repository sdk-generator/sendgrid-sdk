<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response403\Errors;

final class Response403 extends DTO
{
    public Errors $errors;
}
