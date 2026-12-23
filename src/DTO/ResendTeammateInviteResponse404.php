<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendTeammateInviteResponse404Errors;

final class ResendTeammateInviteResponse404 extends DTO
{
    public ResendTeammateInviteResponse404Errors $errors;
}
