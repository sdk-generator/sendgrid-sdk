<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpToAllowListResponse500Errors;

final class Response500 extends DTO
{
    public AddIpToAllowListResponse500Errors $errors;
}
