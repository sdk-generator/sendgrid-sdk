<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\InviteTeammateResponse400Errors;

final class Response400 extends DTO
{
    public InviteTeammateResponse400Errors $errors;
}
