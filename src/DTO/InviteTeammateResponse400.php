<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\InviteTeammateResponse400Errors;

final class InviteTeammateResponse400 extends DTO
{
    public InviteTeammateResponse400Errors $errors;
}
