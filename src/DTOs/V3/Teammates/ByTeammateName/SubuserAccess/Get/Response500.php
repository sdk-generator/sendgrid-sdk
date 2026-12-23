<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse500Errors;

final class Response500 extends DTO
{
    public ListSubuserByTemplateResponse500Errors $errors;
}
