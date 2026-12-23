<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get\Response200\Metadata;

use \SDKRuntime\Models\DTO;

final class NextParams extends DTO
{
    public int $after_subuser_id;

    public int $limit;

    public string $username;
}
