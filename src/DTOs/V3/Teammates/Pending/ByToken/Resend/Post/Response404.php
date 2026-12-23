<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Pending\ByToken\Resend\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendTeammateInviteResponse404Errors;

final class Response404 extends DTO
{
    public ResendTeammateInviteResponse404Errors $errors;
}
