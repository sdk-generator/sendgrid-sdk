<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse401Errors;

final class Response401 extends DTO
{
    public ListSubuserByTemplateResponse401Errors $errors;
}
