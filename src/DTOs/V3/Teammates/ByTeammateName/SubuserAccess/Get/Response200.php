<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200\SubuserAccess;
use \SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200\Metadata;

final class Response200 extends DTO
{
    public Metadata $_metadata;

    public bool $has_restricted_subuser_access;

    public SubuserAccess $subuser_access;
}
