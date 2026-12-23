<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByTeammateName\SubuserAccess\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubuserByTemplateResponse400Errors;

final class Response400 extends DTO
{
    public ListSubuserByTemplateResponse400Errors $errors;
}
